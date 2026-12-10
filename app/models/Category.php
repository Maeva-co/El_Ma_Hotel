<?php

namespace app\models;

use PDO;

class Category {

	private PDO $db;

	public function __construct(PDO $db) {
		$this->db = $db;
	}

	public function all(): array {
		$statement = $this->db->query(
			'SELECT id, label FROM category ORDER BY label COLLATE NOCASE, id'
		);

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}
}
