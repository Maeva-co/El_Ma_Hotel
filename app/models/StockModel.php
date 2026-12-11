<?php

namespace app\models;

use PDO;

class StockModel {

	private PDO $db;

	public function __construct(PDO $db) {
		$this->db = $db;
	}

	public function getProductsInStock(string $search = ''): array {
		$sql = 'SELECT product.id, product.name, category.label AS category,
				SUM(stock.quantity) AS quantity, MAX(stock.entry_date) AS last_entry
			FROM product
			INNER JOIN category ON category.id = product.category_id
			INNER JOIN stock ON stock.product_id = product.id';
		$params = [];
		if ($search !== '') {
			$sql .= ' WHERE product.name LIKE ? OR category.label LIKE ?';
			$params = [ '%' . $search . '%', '%' . $search . '%' ];
		}
		$sql .= ' GROUP BY product.id
			HAVING SUM(stock.quantity) > 0
			ORDER BY product.name COLLATE NOCASE, product.id';

		$statement = $this->db->prepare($sql);
		$statement->execute($params);

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function addArrival(int $productId, int $quantity): void {
		$statement = $this->db->prepare(
			'INSERT INTO stock (product_id, quantity) VALUES (?, ?)'
		);
		$statement->execute([ $productId, $quantity ]);
	}
}