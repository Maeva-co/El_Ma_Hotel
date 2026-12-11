<?php

namespace app\models;

use PDO;

class ReservationModel {

	private PDO $db;

	public function __construct(PDO $db) {
		$this->db = $db;
	}

	public function count(array $filters = []): int {
		$where = [];
		$params = [];
		if ($filters['search'] !== '') {
			$where[] = '(client.name LIKE :search OR client.phone LIKE :search OR room.number LIKE :search OR user.username LIKE :search)';
			$params[':search'] = '%' . $filters['search'] . '%';
		}
		if ($filters['date'] !== '') {
			$where[] = '(reservation.date_start = :date OR reservation.date_end = :date OR (:date >= reservation.date_start AND (reservation.date_end IS NULL OR :date <= reservation.date_end)))';
			$params[':date'] = $filters['date'];
		}
		$sql = 'SELECT COUNT(*) FROM reservation
			INNER JOIN client ON client.id = reservation.client_id
			INNER JOIN room ON room.id = reservation.room_id
			INNER JOIN user ON user.id = reservation.user_id
			WHERE reservation.deleted_at IS NULL';
		if ($where !== []) {
			$sql .= ' AND ' . implode(' AND ', $where);
		}
		$statement = $this->db->prepare($sql);
		$statement->execute($params);
		return (int) $statement->fetchColumn();
	}

	public function paginate(int $page, int $perPage, array $filters = []): array {
		$where = [];
		$params = [];
		if ($filters['search'] !== '') {
			$where[] = '(client.name LIKE :search OR client.phone LIKE :search OR CAST(room.number AS TEXT) LIKE :search OR user.username LIKE :search)';
			$params[':search'] = '%' . $filters['search'] . '%';
		}
		if ($filters['date'] !== '') {
			$where[] = '(reservation.date_start = :date OR reservation.date_end = :date OR (:date >= reservation.date_start AND (reservation.date_end IS NULL OR :date <= reservation.date_end)))';
			$params[':date'] = $filters['date'];
		}
		$sql = 'SELECT reservation.*, client.name AS client_name, client.phone AS client_number,
			room.number AS room_number, room_type.label AS room_type,
			user.username AS employee_name
			FROM reservation
			INNER JOIN client ON client.id = reservation.client_id
			INNER JOIN room ON room.id = reservation.room_id
			INNER JOIN room_type ON room_type.id = room.room_type_id
			INNER JOIN user ON user.id = reservation.user_id
			WHERE reservation.deleted_at IS NULL';
		if ($where !== []) {
			$sql .= ' AND ' . implode(' AND ', $where);
		}
		$sql .= ' ORDER BY reservation.date_start DESC, reservation.id DESC LIMIT :limit OFFSET :offset';
		$statement = $this->db->prepare($sql);
		foreach ($params as $key => $value) {
			$statement->bindValue($key, $value);
		}
		$statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
		$statement->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
		$statement->execute();
		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function find(int $id): ?array {
		$statement = $this->db->prepare('SELECT reservation.*, client.name AS client_name,
			client.phone AS client_number, room.number AS room_number
			FROM reservation
			INNER JOIN client ON client.id = reservation.client_id
			INNER JOIN room ON room.id = reservation.room_id
			WHERE reservation.id = ? AND reservation.deleted_at IS NULL LIMIT 1');
		$statement->execute([ $id ]);
		$row = $statement->fetch(PDO::FETCH_ASSOC);
		return $row === false ? null : $row;
	}

	public function availableRooms(?int $excludeReservationId = null): array {
		$statement = $this->db->prepare('SELECT room.id, room.number, room_type.label AS room_type,
			room_status.label AS status
			FROM room
			INNER JOIN room_type ON room_type.id = room.room_type_id
			INNER JOIN room_status ON room_status.id = room.room_status_id
			WHERE room_status.label = ?
			ORDER BY room.number');
		$statement->execute([ 'Disponible' ]);
		$rooms = $statement->fetchAll(PDO::FETCH_ASSOC);

		if ($excludeReservationId !== null) {
			$reservation = $this->find($excludeReservationId);
			if ($reservation !== null) {
				$currentRoom = (int) $reservation['room_id'];
				foreach ($rooms as $room) {
					if ((int) $room['id'] === $currentRoom) {
						return array_values(array_merge([ $room ], array_values(array_filter($rooms, static fn(array $item): bool => (int) $item['id'] !== $currentRoom))));
					}
				}
				$roomStatement = $this->db->prepare('SELECT room.id, room.number, room_type.label AS room_type,
					room_status.label AS status
					FROM room INNER JOIN room_type ON room_type.id = room.room_type_id
					INNER JOIN room_status ON room_status.id = room.room_status_id
					WHERE room.id = ? LIMIT 1');
				$roomStatement->execute([ $currentRoom ]);
				$current = $roomStatement->fetch(PDO::FETCH_ASSOC);
				if ($current !== false) {
					array_unshift($rooms, $current);
				}
			}
		}
		return $rooms;
	}

	public function findRoom(int $roomId): ?array {
		$statement = $this->db->prepare('SELECT room.id, room.number, room_status.label AS status
			FROM room INNER JOIN room_status ON room_status.id = room.room_status_id
			WHERE room.id = ? LIMIT 1');
		$statement->execute([ $roomId ]);
		$row = $statement->fetch(PDO::FETCH_ASSOC);
		return $row === false ? null : $row;
	}

	public function overlaps(int $roomId, string $dateStart, ?string $dateEnd, ?int $excludeReservationId = null): bool {
		$sql = 'SELECT date_start, date_end FROM reservation WHERE room_id = ?';
		$params = [ $roomId ];
		if ($excludeReservationId !== null) {
			$sql .= ' AND id != ?';
			$params[] = $excludeReservationId;
		}
		$statement = $this->db->prepare($sql);
		$statement->execute($params);
		foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $reservation) {
			$existingEnd = $reservation['date_end'];
			if ($dateEnd === null) {
				if ($existingEnd === null || $existingEnd >= $dateStart) {
					return true;
				}
				continue;
			}
			if ($existingEnd === null) {
				if ($reservation['date_start'] < $dateEnd) {
					return true;
				}
				continue;
			}
			if ($reservation['date_start'] < $dateEnd && $existingEnd >= $dateStart) {
				return true;
			}
		}
		return false;
	}

	public function create(array $data): int {
		$this->db->beginTransaction();
		try {
			$statement = $this->db->prepare('INSERT INTO reservation (room_id, client_id, user_id, date_start, date_end)
				VALUES (?, ?, ?, ?, ?)');
			$statement->execute([ $data['room_id'], $data['client_id'], $data['user_id'], $data['date_start'], $data['date_end'] ]);
			$id = (int) $this->db->lastInsertId();
			$status = $this->db->prepare('SELECT id FROM room_status WHERE label = ? LIMIT 1');
			$status->execute([ 'Réservée' ]);
			$statusId = $status->fetchColumn();
			if ($statusId !== false) {
				$update = $this->db->prepare('UPDATE room SET room_status_id = ? WHERE id = ?');
				$update->execute([ $statusId, $data['room_id'] ]);
			}
			$this->db->commit();
			return $id;
		} catch (\Throwable $exception) {
			$this->db->rollBack();
			throw $exception;
		}
	}

	public function update(int $id, array $data): void {
		$this->db->beginTransaction();
		try {
			$current = $this->find($id);
			if ($current === null) {
				throw new \RuntimeException('Réservation introuvable.');
			}
			$statement = $this->db->prepare('UPDATE reservation
				SET room_id = ?, client_id = ?, date_start = ?, date_end = ?
				WHERE id = ?');
			$statement->execute([ $data['room_id'], $data['client_id'], $data['date_start'], $data['date_end'], $id ]);

			$this->refreshRoomStatus((int) $current['room_id']);
			$this->setReservedStatus((int) $data['room_id']);
			$this->db->commit();
		} catch (\Throwable $exception) {
			$this->db->rollBack();
			throw $exception;
		}
	}

	public function delete(int $id): void {
		$this->db->beginTransaction();
		try {
			$current = $this->find($id);
			if ($current === null) {
				throw new \RuntimeException('Réservation introuvable.');
			}
			$statement = $this->db->prepare("UPDATE reservation SET deleted_at = datetime('now') WHERE id = ? AND deleted_at IS NULL");
			$statement->execute([ $id ]);
			$this->refreshRoomStatus((int) $current['room_id']);
			$this->db->commit();
		} catch (\Throwable $exception) {
			$this->db->rollBack();
			throw $exception;
		}
	}

	public function forceDelete(int $id): void {
		$statement = $this->db->prepare('DELETE FROM reservation WHERE id = ?');
		$statement->execute([ $id ]);
		if ($statement->rowCount() !== 1) throw new \RuntimeException('Réservation introuvable.');
	}

	private function setReservedStatus(int $roomId): void {
		$status = $this->db->prepare('SELECT id FROM room_status WHERE label = ? LIMIT 1');
		$status->execute([ 'Réservée' ]);
		$statusId = $status->fetchColumn();
		if ($statusId !== false) {
			$update = $this->db->prepare('UPDATE room SET room_status_id = ? WHERE id = ?');
			$update->execute([ $statusId, $roomId ]);
		}
	}

	private function refreshRoomStatus(int $roomId): void {
		$count = $this->db->prepare('SELECT COUNT(*) FROM reservation WHERE room_id = ?');
		$count->execute([ $roomId ]);
		if ((int) $count->fetchColumn() === 0) {
			$status = $this->db->prepare('SELECT id FROM room_status WHERE label = ? LIMIT 1');
			$status->execute([ 'Disponible' ]);
			$statusId = $status->fetchColumn();
			if ($statusId !== false) {
				$update = $this->db->prepare('UPDATE room SET room_status_id = ? WHERE id = ?');
				$update->execute([ $statusId, $roomId ]);
			}
		}
	}
}
