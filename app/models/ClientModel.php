<?php

namespace app\models;

use PDO;

class ClientModel {

	private PDO $db;

	public function __construct(PDO $db) {
		$this->db = $db;
	}

	public function count(string $search = ''): int {
		$sql = 'SELECT COUNT(*) FROM client WHERE deleted_at IS NULL';
		$params = [];
		if ($search !== '') {
			$sql .= ' AND (name LIKE :search OR phone LIKE :search)';
			$params[':search'] = '%' . $search . '%';
		}

		$statement = $this->db->prepare($sql);
		$statement->execute($params);
		return (int) $statement->fetchColumn();
	}

	public function paginate(int $page, int $perPage, string $search = '', string $sort = 'name', string $direction = 'asc'): array {
		$allowedSorts = [
			'name' => 'client.name COLLATE NOCASE',
			'phone' => 'client.phone',
			'reservations' => 'COUNT(reservation.id)'
		];
		$orderColumn = $allowedSorts[$sort] ?? $allowedSorts['name'];
		$orderDirection = $direction === 'desc' ? 'DESC' : 'ASC';

		$sql = 'SELECT client.id, client.name, client.phone, COUNT(reservation.id) AS reservation_count
			FROM client
			LEFT JOIN reservation ON reservation.client_id = client.id AND reservation.deleted_at IS NULL
			WHERE client.deleted_at IS NULL';
		$params = [];
		if ($search !== '') {
			$sql .= ' AND (client.name LIKE :search OR client.phone LIKE :search)';
			$params[':search'] = '%' . $search . '%';
		}
		$sql .= ' GROUP BY client.id ORDER BY ' . $orderColumn . ' ' . $orderDirection . ', client.id
			LIMIT :limit OFFSET :offset';

		$statement = $this->db->prepare($sql);
		foreach ($params as $key => $value) {
			$statement->bindValue($key, $value);
		}
		$statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
		$statement->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
		$statement->execute();

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function all(): array {
		$statement = $this->db->query(
			'SELECT id, name, phone FROM client WHERE deleted_at IS NULL ORDER BY name COLLATE NOCASE, id'
		);

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function find(int $id): ?array {
		$statement = $this->db->prepare(
			'SELECT client.id, client.name, client.phone, COUNT(reservation.id) AS reservation_count
			FROM client
			LEFT JOIN reservation ON reservation.client_id = client.id AND reservation.deleted_at IS NULL
			WHERE client.id = ? AND client.deleted_at IS NULL
			GROUP BY client.id
			LIMIT 1'
		);
		$statement->execute([ $id ]);
		$client = $statement->fetch(PDO::FETCH_ASSOC);

		return $client === false ? null : $client;
	}

	public function reservations(int $clientId): array {
		$statement = $this->db->prepare(
			'SELECT reservation.id, reservation.date_start, reservation.date_end,
				room.number AS room_number, room_type.label AS room_type
			FROM reservation
			INNER JOIN room ON room.id = reservation.room_id
			INNER JOIN room_type ON room_type.id = room.room_type_id
			WHERE reservation.client_id = ? AND reservation.deleted_at IS NULL
			ORDER BY reservation.date_start DESC, reservation.id DESC'
		);
		$statement->execute([ $clientId ]);

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function hasReservations(int $id): bool {
		$statement = $this->db->prepare(
			'SELECT EXISTS(SELECT 1 FROM reservation WHERE client_id = ? AND deleted_at IS NULL)'
		);
		$statement->execute([ $id ]);

		return (bool) $statement->fetchColumn();
	}

	public function create(array $data): int {
		$statement = $this->db->prepare(
			'INSERT INTO client (name, phone) VALUES (?, ?)'
		);
		$statement->execute([ $data['name'], $data['phone'] ]);

		return (int) $this->db->lastInsertId();
	}

	public function update(int $id, array $data): void {
		$statement = $this->db->prepare(
			'UPDATE client SET name = ?, phone = ? WHERE id = ?'
		);
		$statement->execute([ $data['name'], $data['phone'], $id ]);

		if ($statement->rowCount() === 0 && $this->find($id) === null) {
			throw new \RuntimeException('Client introuvable.');
		}
	}

	public function delete(int $id): void {
		$statement = $this->db->prepare("UPDATE client SET deleted_at = datetime('now') WHERE id = ? AND deleted_at IS NULL");
		$statement->execute([ $id ]);
		if ($statement->rowCount() !== 1) throw new \RuntimeException('Client introuvable.');
	}

	public function forceDelete(int $id): void {
		$statement = $this->db->prepare('DELETE FROM client WHERE id = ?');
		$statement->execute([ $id ]);
		if ($statement->rowCount() !== 1) throw new \RuntimeException('Client introuvable.');
	}
}
