<?php

namespace app\models;

use PDO;

class OrderLineModel {

	private PDO $db;

	public function __construct(PDO $db) {
		$this->db = $db;
	}

	public function findByOrder(int $orderId): array {
		$statement = $this->db->prepare(
			'SELECT id, order_id, product_id, quantity, unit_price,
				(quantity * unit_price) AS line_total
			FROM order_line
			WHERE order_id = ?
			ORDER BY id'
		);
		$statement->execute([ $orderId ]);

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function findByOrderWithProduct(int $orderId): array {
		$statement = $this->db->prepare(
			'SELECT order_line.id, order_line.order_id, order_line.product_id,
				order_line.quantity, order_line.unit_price,
				(order_line.quantity * order_line.unit_price) AS line_total,
				product.name AS product_name, product.price AS current_product_price
			FROM order_line
			INNER JOIN product ON product.id = order_line.product_id
			WHERE order_line.order_id = ?
			ORDER BY product.name COLLATE NOCASE, order_line.id'
		);
		$statement->execute([ $orderId ]);

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function create(array $data): int {
		$statement = $this->db->prepare(
			'INSERT INTO order_line (order_id, product_id, quantity, unit_price)
			VALUES (?, ?, ?, ?)'
		);
		$statement->execute([
			$data['order_id'],
			$data['product_id'],
			$data['quantity'],
			$data['unit_price']
		]);
		$this->recalculateOrderTotal((int) $data['order_id']);

		return (int) $this->db->lastInsertId();
	}

	public function updateQuantity(int $lineId, int $orderId, int $quantity): void {
		$statement = $this->db->prepare(
			'UPDATE order_line
			SET quantity = ?
			WHERE id = ? AND order_id = ?'
		);
		$statement->execute([ $quantity, $lineId, $orderId ]);

		if ($statement->rowCount() === 0) {
			throw new \RuntimeException('Ligne de commande introuvable.');
		}
		$this->recalculateOrderTotal($orderId);
	}

	public function update(int $lineId, int $orderId, array $data): void {
		$statement = $this->db->prepare(
			'UPDATE order_line
			SET product_id = ?, quantity = ?, unit_price = ?
			WHERE id = ? AND order_id = ?'
		);
		$statement->execute([
			$data['product_id'],
			$data['quantity'],
			$data['unit_price'],
			$lineId,
			$orderId
		]);

		if ($statement->rowCount() === 0) {
			$existing = $this->db->prepare('SELECT id FROM order_line WHERE id = ? AND order_id = ?');
			$existing->execute([ $lineId, $orderId ]);
			if ($existing->fetchColumn() === false) {
				throw new \RuntimeException('Ligne de commande introuvable.');
			}
		}
		$this->recalculateOrderTotal($orderId);
	}

	public function deleteFromOrder(int $lineId, int $orderId): void {
		$statement = $this->db->prepare(
			'DELETE FROM order_line WHERE id = ? AND order_id = ?'
		);
		$statement->execute([ $lineId, $orderId ]);

		if ($statement->rowCount() === 0) {
			throw new \RuntimeException('Ligne de commande introuvable.');
		}
		$this->recalculateOrderTotal($orderId);
	}

	private function recalculateOrderTotal(int $orderId): void {
		(new OrderModel($this->db))->recalculateTotal($orderId);
	}
}
