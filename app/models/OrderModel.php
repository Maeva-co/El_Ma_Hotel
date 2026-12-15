<?php

namespace app\models;

use PDO;

class OrderModel {
	private PDO $db;

	public function __construct(PDO $db) {
		$this->db = $db;
	}

	private function orderClause(string $sort, string $direction): string {
		$allowedSorts = [
			'id' => '"order".id',
			'client' => 'client.name COLLATE NOCASE',
			'phone' => 'client.phone',
			'lines' => 'COUNT(order_line.id)',
			'total' => '"order".total_amount',
			'status' => '"order".status',
			'date' => '"order".created_at'
		];
		$orderColumn = $allowedSorts[$sort] ?? $allowedSorts['date'];
		$orderDirection = $direction === 'asc' ? 'ASC' : 'DESC';
		return ' ORDER BY ' . $orderColumn . ' ' . $orderDirection . ', "order".id DESC';
	}

	public function allWithClient(string $sort = 'date', string $direction = 'desc', string $search = '', string $statusFilter = ''): array {
		$sql = 'SELECT "order".id, "order".client_id, "order".user_id, "order".status,
				"order".total_amount, "order".created_at, "order".updated_at,
				client.name AS client_name, client.phone AS client_phone,
				COUNT(order_line.id) AS line_count
			FROM "order"
			INNER JOIN client ON client.id = "order".client_id
			LEFT JOIN order_line ON order_line.order_id = "order".id';
		$params = [];
		$where = ['"order".deleted_at IS NULL'];
		if ($search !== '') {
			$where[] = '(CAST("order".id AS TEXT) LIKE :search
				OR client.name LIKE :search
				OR client.phone LIKE :search
				OR "order".status LIKE :search
				OR "order".created_at LIKE :search)';
			$params[':search'] = '%' . $search . '%';
		}
		if ($statusFilter !== '') {
			$where[] = '"order".status = :status';
			$params[':status'] = $statusFilter;
		}
		if ($where !== []) {
			$sql .= ' WHERE ' . implode(' AND ', $where);
		}
		$sql .= ' GROUP BY "order".id' . $this->orderClause($sort, $direction);
		$statement = $this->db->prepare($sql);
		$statement->execute($params);
		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function allByUserWithClient(int $userId, string $sort = 'date', string $direction = 'desc', string $search = '', string $statusFilter = ''): array {
		$sql = 'SELECT "order".id, "order".client_id, "order".user_id, "order".status,
				"order".total_amount, "order".created_at, "order".updated_at,
				client.name AS client_name, client.phone AS client_phone,
				COUNT(order_line.id) AS line_count
			FROM "order"
			INNER JOIN client ON client.id = "order".client_id
			LEFT JOIN order_line ON order_line.order_id = "order".id
			WHERE "order".user_id = :userId';
		$params = [ ':userId' => $userId ];
		$where = ['"order".deleted_at IS NULL'];
		if ($search !== '') {
			$where[] = '(CAST("order".id AS TEXT) LIKE :search
				OR client.name LIKE :search
				OR client.phone LIKE :search
				OR "order".status LIKE :search
				OR "order".created_at LIKE :search)';
			$params[':search'] = '%' . $search . '%';
		}
		if ($statusFilter !== '') {
			$where[] = '"order".status = :status';
			$params[':status'] = $statusFilter;
		}
		if ($where !== []) {
			$sql .= ' AND ' . implode(' AND ', $where);
		}
		$sql .= ' GROUP BY "order".id' . $this->orderClause($sort, $direction);
		$statement = $this->db->prepare($sql);
		$statement->execute($params);
		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function find(int $id): ?array {
		$statement = $this->db->prepare(
			'SELECT id, client_id, user_id, status, total_amount, created_at, updated_at
			FROM "order"
			WHERE id = ? AND deleted_at IS NULL
			LIMIT 1'
		);
		$statement->execute([ $id ]);
		$order = $statement->fetch(PDO::FETCH_ASSOC);

		return $order === false ? null : $order;
	}

	public function findWithClient(int $id): ?array {
		$statement = $this->db->prepare(
			'SELECT "order".id, "order".client_id, "order".user_id, "order".status,
				"order".total_amount, "order".created_at, "order".updated_at,
				client.name AS client_name, client.phone AS client_phone
			FROM "order"
			INNER JOIN client ON client.id = "order".client_id
			WHERE "order".id = ?
			LIMIT 1'
		);
		$statement->execute([ $id ]);
		$order = $statement->fetch(PDO::FETCH_ASSOC);

		return $order === false ? null : $order;
	}

	public function create(array $data): int {
		$statement = $this->db->prepare(
			'INSERT INTO "order" (client_id, user_id, status, total_amount)
			VALUES (?, ?, ?, ?)'
		);
		$statement->execute([
			$data['client_id'],
			$data['user_id'],
			$data['status'] ?? 'draft',
			$data['total_amount'] ?? 0
		]);

		return (int) $this->db->lastInsertId();
	}

	public function updateStatus(int $id, string $status): void {
		$statement = $this->db->prepare(
			'UPDATE "order"
			SET status = ?, updated_at = datetime(\'now\')
			WHERE id = ?'
		);
		$statement->execute([ $status, $id ]);

		if ($statement->rowCount() === 0 && $this->find($id) === null) {
			throw new \RuntimeException('Commande introuvable.');
		}
	}

	public function recalculateTotal(int $id): float {
		$statement = $this->db->prepare(
			'SELECT COALESCE(SUM(quantity * unit_price), 0)
			FROM order_line
			WHERE order_id = ?'
		);
		$statement->execute([ $id ]);
		$total = (float) $statement->fetchColumn();

		$update = $this->db->prepare(
			'UPDATE "order"
			SET total_amount = ?, updated_at = datetime(\'now\')
			WHERE id = ?'
		);
		$update->execute([ $total, $id ]);

		return $total;
	}

	public function delete(int $id): void {
		$statement = $this->db->prepare("UPDATE \"order\" SET deleted_at = datetime('now'), updated_at = datetime('now') WHERE id = ? AND deleted_at IS NULL");
		$statement->execute([ $id ]);
		if ($statement->rowCount() !== 1) throw new \RuntimeException('Commande introuvable.');
	}

	public function forceDelete(int $id): void {
		$statement = $this->db->prepare('DELETE FROM "order" WHERE id = ?');
		$statement->execute([ $id ]);
		if ($statement->rowCount() !== 1) throw new \RuntimeException('Commande introuvable.');
	}

	public static function lister(): array
    {
        $pdo = Flight::db();
        return $pdo->query('SELECT * FROM order ORDER BY id')
                   ->fetchAll(PDO::FETCH_ASSOC);
    }
}