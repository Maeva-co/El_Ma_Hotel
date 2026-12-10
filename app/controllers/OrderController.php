<?php

namespace app\controllers;

use app\models\Client;
use app\models\Order;
use app\models\OrderLine;
use app\models\Product;

class OrderController extends BaseController
{
	private const ALLOWED_ROLES = ['Utilisateur', 'Gestionnaire', 'Administrateur'];
	private const MANAGER_ROLES = ['Gestionnaire', 'Administrateur'];
	private const ALLOWED_STATUSES = ['draft', 'validated', 'delivered', 'cancelled'];
	public function index()
	{
		$user = $this->requireAllowedUser();
		if ($user === null) {
			return;
		}
		$orderModel = new Order($this->app->db());
		$orders = in_array($user['role'] ?? '', self::MANAGER_ROLES, true)
			? $orderModel->allWithClient()
			: $orderModel->allByUserWithClient((int) $user['id']);

		$this->renderPage('commandes', true, 'commandes/liste', [
			'commandes' => self::ALLOWED_ROLES
		], [
			'authUser' => $user,
			'csrfToken' => $this->csrfToken(),
			'orders' => $orders,
			'isManager' => in_array($user['role'] ?? '', self::MANAGER_ROLES, true)
		]);
	}

	public function show(int $id)
	{
		$user = $this->requireAllowedUser();
		if ($user === null) {
			return;
		}

		$orderModel = new Order($this->app->db());
		$order = $orderModel->findWithClient($id);
		if ($order === null) {
			$this->app->response()->status(404);
			$this->renderPublicPage('introuvable', 'erreurs/404');
			return;
		}

		if (!$this->canAccessOrder($user, $order)) {
			$this->denyAccess();
			return;
		}

		$lines = (new OrderLine($this->app->db()))->findByOrderWithProduct($id);
		$products = (new Product($this->app->db()))->all();

		$this->renderPage('commandes', true, 'commandes/detail', [
			'commandes' => self::ALLOWED_ROLES
		], [
			'authUser' => $user,
			'csrfToken' => $this->csrfToken(),
			'order' => $order,
			'lines' => $lines,
			'products' => $products,
			'canEdit' => $this->canEditOrder($user, $order),
			'canCancel' => $this->canCancelOrder($user, $order)
		]);
	}

	public function create(): void
	{
		$user = $this->requireAllowedUser();
		if ($user === null) {
			return;
		}

		$clients = (new Client($this->app->db()))->all();
		$products = (new Product($this->app->db()))->all();

		$this->renderPage('commandes', true, 'commandes/creer', [
			'commandes' => self::ALLOWED_ROLES
		], [
			'authUser' => $user,
			'csrfToken' => $this->csrfToken(),
			'clients' => $clients,
			'products' => $products
		]);
	}

	public function store(): void
	{
		$user = $this->requireAllowedUser();
		if ($user === null) {
			return;
		}
		if (!$this->verifyCsrf()) {
			$this->denyAccess();
			return;
		}

		$data = $this->app->request()->data;
		$clientId = (int) ($data->client_id ?? 0);
		$rawLines = is_array($data->lines ?? null) ? $data->lines : [];

		$cleanLines = [];
		foreach ($rawLines as $line) {
			$productId = (int) ($line['product_id'] ?? 0);
			$quantity = (int) ($line['quantity'] ?? 0);
			if ($productId > 0 && $quantity > 0) {
				$cleanLines[] = [
					'product_id' => $productId,
					'quantity' => $quantity
				];
			}
		}

		if ($clientId <= 0 || $cleanLines === []) {
			$this->app->redirect('/commandes/nouvelle');
			return;
		}

		$db = $this->app->db();
		$orderModel = new Order($db);
		$orderLineModel = new OrderLine($db);
		$productModel = new Product($db);

		$db->beginTransaction();
		try {
			$orderId = $orderModel->create([
				'client_id' => $clientId,
				'user_id' => (int) $user['id'],
				'status' => 'draft',
				'total_amount' => 0
			]);

			foreach ($cleanLines as $line) {
				$product = $productModel->find($line['product_id']);
				if ($product === null) {
					continue;
				}
				// Copie du prix unitaire du produit au moment de la commande
				$orderLineModel->create([
					'order_id' => $orderId,
					'product_id' => $line['product_id'],
					'quantity' => $line['quantity'],
					'unit_price' => (float) $product['price']
				]);
			}

			$orderModel->recalculateTotal($orderId);
			$db->commit();

			$this->app->redirect('/commandes/' . $orderId);
		} catch (\Throwable $e) {
			$db->rollBack();
			throw $e;
		}
	}

	public function addLine(int $id): void
	{
		$user = $this->requireAllowedUser();
		if ($user === null) {
			return;
		}
		if (!$this->verifyCsrf()) {
			$this->denyAccess();
			return;
		}

		$db = $this->app->db();
		$orderModel = new Order($db);
		$order = $orderModel->find($id);
		if ($order === null || !$this->canEditOrder($user, $order)) {
			$this->denyAccess();
			return;
		}

		$data = $this->app->request()->data;
		$productId = (int) ($data->product_id ?? 0);
		$quantity = (int) ($data->quantity ?? 0);

		$product = (new Product($db))->find($productId);
		if ($product !== null && $quantity > 0) {
			(new OrderLine($db))->create([
				'order_id' => $id,
				'product_id' => $productId,
				'quantity' => $quantity,
				'unit_price' => (float) $product['price']
			]);
			$orderModel->recalculateTotal($id);
		}

		$this->app->redirect('/commandes/' . $id);
	}

	public function updateLine(int $id, int $lineId): void
	{
		$user = $this->requireAllowedUser();
		if ($user === null) {
			return;
		}
		if (!$this->verifyCsrf()) {
			$this->denyAccess();
			return;
		}

		$db = $this->app->db();
		$orderModel = new Order($db);
		$order = $orderModel->find($id);
		if ($order === null || !$this->canEditOrder($user, $order)) {
			$this->denyAccess();
			return;
		}

		$quantity = (int) ($this->app->request()->data->quantity ?? 0);
		$orderLineModel = new OrderLine($db);

		if ($quantity > 0) {
			$orderLineModel->updateQuantity($lineId, $id, $quantity);
		} else {
			$orderLineModel->deleteFromOrder($lineId, $id);
		}

		$orderModel->recalculateTotal($id);
		$this->app->redirect('/commandes/' . $id);
	}

	public function deleteLine(int $id, int $lineId): void
	{
		$user = $this->requireAllowedUser();
		if ($user === null) {
			return;
		}
		if (!$this->verifyCsrf()) {
			$this->denyAccess();
			return;
		}

		$db = $this->app->db();
		$orderModel = new Order($db);
		$order = $orderModel->find($id);
		if ($order === null || !$this->canEditOrder($user, $order)) {
			$this->denyAccess();
			return;
		}

		(new OrderLine($db))->deleteFromOrder($lineId, $id);
		$orderModel->recalculateTotal($id);

		$this->app->redirect('/commandes/' . $id);
	}

	public function updateStatus(int $id): void
	{
		$user = $this->requireAllowedUser();
		if ($user === null) {
			return;
		}
		if (!$this->verifyCsrf()) {
			$this->denyAccess();
			return;
		}

		$orderModel = new Order($this->app->db());
		$order = $orderModel->find($id);
		if ($order === null) {
			$this->app->response()->status(404);
			$this->renderPublicPage('introuvable', 'erreurs/404');
			return;
		}

		$newStatus = (string) ($this->app->request()->data->status ?? '');
		if (!in_array($newStatus, self::ALLOWED_STATUSES, true)) {
			$this->app->redirect('/commandes/' . $id);
			return;
		}

		// Annulation : réservée au gestionnaire/administrateur (ou propriétaire si encore en brouillon)
		if ($newStatus === 'cancelled') {
			if (!$this->canCancelOrder($user, $order)) {
				$this->denyAccess();
				return;
			}
		} elseif (!$this->canTransitionStatus($user, $order, $newStatus)) {
			$this->denyAccess();
			return;
		}

		$orderModel->updateStatus($id, $newStatus);
		$this->app->redirect('/commandes/' . $id);
	}

	private function requireAllowedUser(): ?array
	{
		$user = $_SESSION['hotel_user'] ?? null;
		if (!is_array($user)) {
			$this->app->redirect('/connexion');
			return null;
		}
		if (!in_array($user['role'] ?? '', self::ALLOWED_ROLES, true)) {
			$this->denyAccess();
			return null;
		}
		return $user;
	}

	private function denyAccess(): void
	{
		$this->app->response()->status(403);
		$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
	}

	private function isManager(array $user): bool
	{
		return in_array($user['role'] ?? '', self::MANAGER_ROLES, true);
	}

	private function isOwner(array $user, array $order): bool
	{
		return (int) ($order['user_id'] ?? 0) === (int) ($user['id'] ?? 0);
	}

	private function canAccessOrder(array $user, array $order): bool
	{
		return $this->isManager($user) || $this->isOwner($user, $order);
	}

	private function canEditOrder(array $user, array $order): bool
	{
		// Un utilisateur ne modifie que ses propres commandes, et uniquement tant qu'elle est en brouillon
		return $this->isOwner($user, $order) && ($order['status'] ?? '') === 'draft';
	}

	private function canCancelOrder(array $user, array $order): bool
	{
		$status = $order['status'] ?? '';
		if ($status === 'delivered' || $status === 'cancelled') {
			return false;
		}
		return $this->isManager($user) || ($this->isOwner($user, $order) && $status === 'draft');
	}

	private function canTransitionStatus(array $user, array $order, string $newStatus): bool
	{
		$current = $order['status'] ?? '';
		if ($current === 'draft' && $newStatus === 'validated') {
			return $this->isOwner($user, $order) || $this->isManager($user);
		}
		if ($current === 'validated' && $newStatus === 'delivered') {
			return $this->isManager($user);
		}
		return false;
	}
}
