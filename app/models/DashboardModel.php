<?php

namespace app\models;

use PDO;

class DashboardModel {
	private PDO $db;

	public function __construct(PDO $db) {
		$this->db = $db;
	}

	public function todayOrders(): int {
		$statement = $this->db->query(
			'Select COUNT(*) AS total_orders
			FROM "order"
			WHERE deleted_at IS NULL
			AND DATE(created_at) = DATE(\'now\', \'localtime\')'
		);
		return (int) $statement->fetchColumn();
	}

	public function revenue(string $dateStart, string $dateEnd): float {
		$statement = $this->db->prepare(
			'Select COALESCE(SUM(total_amount), 0) AS revenue
			FROM "order"
			WHERE deleted_at IS NULL
			AND status IN (\'validated\', \'delivered\')
			AND DATE(created_at) BETWEEN :date_start AND :date_end'
		);
		$statement->execute([':date_start' => $dateStart, ':date_end' => $dateEnd]);
		return (float) $statement->fetchColumn();
	}

	public function pendingOrders(string $dateStart, string $dateEnd): int {
		$statement = $this->db->prepare(
			'Select COUNT(*) AS pending_orders
			FROM "order"
			WHERE deleted_at IS NULL
			AND status IN (\'draft\', \'validated\')
			AND DATE(created_at) BETWEEN :date_start AND :date_end'
		);
		$statement->execute([':date_start' => $dateStart, ':date_end' => $dateEnd]);
		return (int) $statement->fetchColumn();
	}

	public function revenueEvolution(string $dateStart, string $dateEnd): array {
		$statement = $this->db->prepare(
			'Select DATE(created_at) AS period,
				COALESCE(SUM(total_amount), 0) AS revenue
			FROM "order"
			WHERE deleted_at IS NULL
			AND status IN (\'validated\', \'delivered\')
			AND DATE(created_at) BETWEEN :date_start AND :date_end
			GROUP BY DATE(created_at)
			ORDER BY period ASC'
		);
		$statement->execute([':date_start' => $dateStart, ':date_end' => $dateEnd]);
		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}
}
