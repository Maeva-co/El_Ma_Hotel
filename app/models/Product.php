<?php

namespace app\models;

use PDO;

class Product {

	private PDO $db;

	public function __construct(PDO $db) {
		$this->db = $db;
	}

	public function all(): array {
		$statement = $this->db->query(
			'SELECT product.id, product.category_id, product.name, product.description,
				product.price, product.image, category.label AS category_label
			FROM product
			INNER JOIN category ON category.id = product.category_id
			ORDER BY category.label COLLATE NOCASE, product.name COLLATE NOCASE, product.id'
		);

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}
}
