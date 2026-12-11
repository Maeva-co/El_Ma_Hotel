<?php

namespace app\models;

use PDO;

class CategoryModel {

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

	public function find(int $id): ?array {
		$statement = $this->db->prepare('SELECT id, label FROM category WHERE id = ? LIMIT 1');
		$statement->execute([ $id ]);
		$category = $statement->fetch(PDO::FETCH_ASSOC);

		return $category === false ? null : $category;
	}
}
