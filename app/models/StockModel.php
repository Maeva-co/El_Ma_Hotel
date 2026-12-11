<?php

namespace app\models;

use PDO;

class StockModel {

	private PDO $db;

	public function __construct(PDO $db) {
		$this->db = $db;
	}

	public function getProductsInStock(string $search = '', string $sort = 'name', string $direction = 'asc', string $dateFilter = ''): array {
		$allowedSorts = [
			'name' => 'product.name COLLATE NOCASE',
			'category' => 'category.label COLLATE NOCASE',
			'quantity' => 'SUM(stock.quantity)',
			'date' => 'MAX(stock.entry_date)'
		];
		$orderColumn = $allowedSorts[$sort] ?? $allowedSorts['name'];
		$orderDirection = $direction === 'desc' ? 'DESC' : 'ASC';

		$sql = 'SELECT product.id, product.name, category.label AS category,
				SUM(stock.quantity) AS quantity, MAX(stock.entry_date) AS last_entry
			FROM product
			INNER JOIN category ON category.id = product.category_id
			INNER JOIN stock ON stock.product_id = product.id
			WHERE product.deleted_at IS NULL';
		$params = [];
		if ($search !== '') {
			$sql .= ' AND (product.name LIKE :search OR category.label LIKE :search)';
			$params[':search'] = '%' . $search . '%';
		}
		$sql .= ' GROUP BY product.id
			HAVING SUM(stock.quantity) > 0';
		if ($dateFilter !== '') {
			$sql .= ' AND date(MAX(stock.entry_date)) = :date';
			$params[':date'] = $dateFilter;
		}
		$sql .= ' ORDER BY ' . $orderColumn . ' ' . $orderDirection . ', product.id';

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