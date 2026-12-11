<?php

namespace app\models;

use PDO;

class ProductModel {

	public const DEFAULT_IMAGE = 'serviette.jpg';

	private PDO $db;

	public function __construct(PDO $db) {
		$this->db = $db;
	}

	public function all(string $sort = 'name', string $direction = 'asc', string $search = '', int $categoryId = 0): array {
		$allowedSorts = [
			'name' => 'product.name COLLATE NOCASE',
			'price' => 'product.price',
			'category' => 'category.label COLLATE NOCASE'
		];
		$orderColumn = $allowedSorts[$sort] ?? $allowedSorts['name'];
		$orderDirection = $direction === 'desc' ? 'DESC' : 'ASC';

		$params = [];
		$sql = 'SELECT product.id, product.category_id, product.name, product.description,
				product.price, product.image, category.label AS category_label
			FROM product
			INNER JOIN category ON category.id = product.category_id';
		$where = ['product.deleted_at IS NULL'];
		if ($search !== '') {
			$where[] = '(product.name LIKE :search
				OR product.description LIKE :search
				OR CAST(product.price AS TEXT) LIKE :search
				OR category.label LIKE :search)';
			$params[':search'] = '%' . $search . '%';
		}
		if ($categoryId > 0) {
			$where[] = 'product.category_id = :categoryId';
			$params[':categoryId'] = $categoryId;
		}
		if ($where !== []) {
			$sql .= ' WHERE ' . implode(' AND ', $where);
		}
		$sql .= ' ORDER BY ' . $orderColumn . ' ' . $orderDirection . ', product.id';

		$statement = $this->db->prepare($sql);
		$statement->execute($params);

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function find(int $id): ?array {
		$statement = $this->db->prepare(
			'SELECT product.id, product.category_id, product.name, product.description,
				product.price, product.image, category.label AS category_label
			FROM product
			INNER JOIN category ON category.id = product.category_id
			WHERE product.id = ? AND product.deleted_at IS NULL
			LIMIT 1'
		);
		$statement->execute([ $id ]);
		$product = $statement->fetch(PDO::FETCH_ASSOC);

		return $product === false ? null : $product;
	}

	public function create(array $data): int {
		$statement = $this->db->prepare(
			'INSERT INTO product (category_id, name, description, price, image)
			VALUES (?, ?, ?, ?, ?)'
		);
		$statement->execute([
			$data['category_id'],
			$data['name'],
			$data['description'],
			$data['price'],
			self::DEFAULT_IMAGE
		]);

		return (int) $this->db->lastInsertId();
	}

	public function update(int $id, array $data): void {
		$statement = $this->db->prepare(
			'UPDATE product
			SET category_id = ?, name = ?, description = ?, price = ?, image = ?
			WHERE id = ?'
		);
		$statement->execute([
			$data['category_id'],
			$data['name'],
			$data['description'],
			$data['price'],
			self::DEFAULT_IMAGE,
			$id
		]);

		if ($statement->rowCount() === 0 && $this->find($id) === null) {
			throw new \RuntimeException('Produit introuvable.');
		}
	}

	public function delete(int $id): void {
		$statement = $this->db->prepare("UPDATE product SET deleted_at = datetime('now') WHERE id = ? AND deleted_at IS NULL");
		$statement->execute([ $id ]);
		if ($statement->rowCount() !== 1) throw new \RuntimeException('Produit introuvable.');
	}

	public function forceDelete(int $id): void {
		$linked = $this->db->prepare('SELECT EXISTS(SELECT 1 FROM order_line WHERE product_id = ?)');
		$linked->execute([ $id ]);
		if ((bool) $linked->fetchColumn()) throw new \RuntimeException('Produit lié à une commande.');
		$statement = $this->db->prepare('DELETE FROM product WHERE id = ?');
		$statement->execute([ $id ]);
		if ($statement->rowCount() !== 1) throw new \RuntimeException('Produit introuvable.');
	}
}
