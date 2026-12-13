<?php

namespace app\controllers;

use app\models\ClientModel;
use app\models\OrderLineModel;
use app\models\OrderModel;
use app\models\ProductModel;
use PDO;
use Throwable;

class OrderController extends BaseController {

	private const ALLOWED_ROLES = ['Utilisateur', 'Gestionnaire', 'Administrateur'];
	private const STAFF_ROLES = ['Gestionnaire', 'Administrateur'];
	private const LINE_SLOTS = 8;

	public function index(): void {
		$user = $this->requireAccess(self::ALLOWED_ROLES);
		if ($user === null) return;
		$this->ensureOrderSchema();

		$request = $this->app->request();
		$sortValue = $request->query->sort ?? 'date';
		$directionValue = $request->query->direction ?? 'desc';
		$sort = is_string($sortValue) && in_array($sortValue, ['id', 'client', 'phone', 'lines', 'total', 'status', 'date'], true) ? $sortValue : 'date';
		$direction = is_string($directionValue) && $directionValue === 'asc' ? 'asc' : 'desc';
		$searchValue = $request->query->search ?? '';
		$search = is_string($searchValue) ? trim($searchValue) : '';
		$statusValue = $request->query->status ?? '';
		$statusFilter = is_string($statusValue) && in_array($statusValue, ['draft', 'validated', 'delivered', 'cancelled'], true) ? $statusValue : '';

		$model = new OrderModel($this->app->db());
		$orders = in_array($user['role'], self::STAFF_ROLES, true)
			? $model->allWithClient($sort, $direction, $search, $statusFilter)
			: $model->allByUserWithClient((int) $user['id'], $sort, $direction, $search, $statusFilter);

		$this->renderPage('commandes', true, 'commandes/liste', [], [
			'authUser' => $user,
			'csrfToken' => $this->csrfToken(),
			'orders' => $orders,
			'total' => count($orders),
			'page' => 1,
			'totalPages' => 1,
			'sort' => $sort,
			'direction' => $direction,
			'search' => $search,
			'statusFilter' => $statusFilter
		]);
	}

	public function createForm(): void {
		$user = $this->requireAccess(self::ALLOWED_ROLES);
		if ($user === null) return;
		$this->ensureOrderSchema();

		$this->renderCreateForm($user, $this->emptyLines(1), [
			'client_id' => '',
			'lines' => $this->emptyLines(1)
		], []);
	}

	public function editForm($id): void {
		$user = $this->requireAccess(self::ALLOWED_ROLES);
		if ($user === null) return;
		$this->ensureOrderSchema();

		$id = (int) $id;
		$orderModel = new OrderModel($this->app->db());
		$order = $orderModel->findWithClient($id);
		if ($order === null) {
			$this->notFound();
			return;
		}
		if (!$this->canEditOrder($user, $order)) {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return;
		}

		$lines = (new OrderLineModel($this->app->db()))->findByOrder($id);
		$lines = array_map(static fn(array $line): array => [
			'line_id' => $line['id'],
			'product_id' => $line['product_id'],
			'quantity' => $line['quantity']
		], $lines);
		if ($lines === []) $lines = $this->emptyLines(1);
		$this->renderCreateForm($user, $this->trimEmptyLines($lines), [
			'client_id' => $order['client_id'],
			'lines' => $lines
		], [], $order);
	}

	public function store(): void {
		$user = $this->requireAccess(self::ALLOWED_ROLES);
		if ($user === null) return;
		$this->ensureOrderSchema();

		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/commandes/nouvelle');
			return;
		}

		$clientModel = new ClientModel($this->app->db());
		$productModel = new ProductModel($this->app->db());
		$clientValue = $this->postValue('client_id');
		$clientId = filter_var($clientValue, FILTER_VALIDATE_INT);
		$rawLines = $_POST['lines'] ?? [];
		$rawLines = is_array($rawLines) ? $rawLines : [];
		$oldLines = $this->emptyLines();
		$errors = [];
		if (count($rawLines) > self::LINE_SLOTS) {
			$errors['lines'] = 'Une commande ne peut pas dépasser ' . self::LINE_SLOTS . ' lignes.';
		}
		$rawLines = array_slice($rawLines, 0, self::LINE_SLOTS);

		if ($clientId === false || $clientId < 1 || $clientModel->find((int) $clientId) === null) {
			$errors['client_id'] = 'Choisissez un client valide.';
		}

		$lineItems = [];
		foreach ($oldLines as $index => $_) {
			$postedLine = $rawLines[$index] ?? [];
			if (!is_array($postedLine)) $postedLine = [];
			$productRaw = $postedLine['product_id'] ?? '';
			$quantityRaw = $postedLine['quantity'] ?? '';
			$productValue = is_scalar($productRaw) ? trim((string) $productRaw) : '';
			$quantityValue = is_scalar($quantityRaw) ? trim((string) $quantityRaw) : '';
			$oldLines[$index] = ['product_id' => $productValue, 'quantity' => $quantityValue];
			if ($productValue === '' && $quantityValue === '') continue;

			$productId = filter_var($productValue, FILTER_VALIDATE_INT);
			$quantity = filter_var($quantityValue, FILTER_VALIDATE_INT);
			if ($productId === false || $productId < 1) {
				$errors['lines.' . $index . '.product_id'] = 'Sélectionnez un produit pour cette ligne.';
				continue;
			}
			if ($quantity === false || $quantity < 1 || $quantity > 9999) {
				$errors['lines.' . $index . '.quantity'] = 'La quantité doit être comprise entre 1 et 9 999.';
				continue;
			}
			$product = $productModel->find((int) $productId);
			if ($product === null) {
				$errors['lines.' . $index . '.product_id'] = 'Ce produit n’existe plus dans le catalogue.';
				continue;
			}

			$lineItems[] = [
				'product_id' => (int) $productId,
				'quantity' => (int) $quantity,
				'unit_price' => (int) $product['price']
			];
		}

		if ($lineItems === [] && !isset($errors['lines'])) {
			$errors['lines'] = 'Ajoutez au moins un produit à la commande.';
		}

		if ($errors !== []) {
			$displayLines = $this->trimEmptyLines($oldLines);
			$this->renderCreateForm($user, $displayLines, ['client_id' => $clientValue, 'lines' => $displayLines], $errors);
			return;
		}

		$db = $this->app->db();
		$transactionStage = 'démarrage de la transaction';
		try {
			$db->beginTransaction();
			$orderModel = new OrderModel($db);
			$lineModel = new OrderLineModel($db);
			$transactionStage = 'création de la commande';
			$orderId = $orderModel->create([
				'client_id' => (int) $clientId,
				'user_id' => (int) $user['id'],
				'status' => 'draft',
				'total_amount' => 0
			]);

			foreach ($lineItems as $lineIndex => $line) {
				$transactionStage = 'création de la ligne ' . ($lineIndex + 1);
				$lineModel->create($line + ['order_id' => $orderId]);
			}
			$transactionStage = 'calcul du total';
			$orderModel->recalculateTotal($orderId);
			$transactionStage = 'validation de la transaction';
			$db->commit();
		} catch (Throwable $exception) {
			$errorReference = strtoupper(bin2hex(random_bytes(4)));
			error_log('[OrderController::store][' . $errorReference . '][' . $transactionStage . '] ' . $exception);
			if ($db->inTransaction()) {
				try {
					$db->rollBack();
				} catch (Throwable $rollbackException) {
					error_log('[OrderController::store][' . $errorReference . '] Rollback failed: ' . $rollbackException);
				}
			}
			$displayLines = $this->trimEmptyLines($oldLines);
			$formError = 'La commande n’a pas pu être enregistrée. Référence : ' . $errorReference . '.';
			if (\Tracy\Debugger::$showBar === true) {
				$formError .= ' Détail : ' . $exception->getMessage();
			}
			$this->renderCreateForm($user, $displayLines, ['client_id' => $clientValue, 'lines' => $displayLines], [
				'form' => $formError
			]);
			return;
		}

		$this->setFlash('success', 'La commande a été créée avec ses lignes.');
		$this->app->redirect('/app/commandes/' . $orderId);
	}

	public function update($id): void {
		$user = $this->requireAccess(self::ALLOWED_ROLES);
		if ($user === null) return;
		$this->ensureOrderSchema();
		$id = (int) $id;
		$orderModel = new OrderModel($this->app->db());
		$order = $orderModel->find($id);
		if ($order === null) {
			$this->notFound();
			return;
		}
		if (!$this->canEditOrder($user, $order)) {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return;
		}
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/commandes/' . $id . '/modifier');
			return;
		}

		$lineModel = new OrderLineModel($this->app->db());
		$existingLines = $lineModel->findByOrder($id);
		$existingById = [];
		foreach ($existingLines as $existingLine) $existingById[(int) $existingLine['id']] = $existingLine;
		$rawLines = $_POST['lines'] ?? [];
		$rawLines = is_array($rawLines) ? $rawLines : [];
		$oldLines = $this->emptyLines();
		$lineItems = [];
		$errors = [];
		if (count($rawLines) > self::LINE_SLOTS) {
			$errors['lines'] = 'Une commande ne peut pas dépasser ' . self::LINE_SLOTS . ' lignes.';
		}
		$rawLines = array_slice($rawLines, 0, self::LINE_SLOTS);
		$seenLineIds = [];
		$productModel = new ProductModel($this->app->db());

		foreach ($oldLines as $index => $_) {
			$postedLine = $rawLines[$index] ?? [];
			if (!is_array($postedLine)) $postedLine = [];
			$productRaw = $postedLine['product_id'] ?? '';
			$quantityRaw = $postedLine['quantity'] ?? '';
			$lineRaw = $postedLine['line_id'] ?? '';
			$productValue = is_scalar($productRaw) ? trim((string) $productRaw) : '';
			$quantityValue = is_scalar($quantityRaw) ? trim((string) $quantityRaw) : '';
			$lineIdValue = is_scalar($lineRaw) ? trim((string) $lineRaw) : '';
			$oldLines[$index] = ['line_id' => $lineIdValue, 'product_id' => $productValue, 'quantity' => $quantityValue];
			if ($productValue === '' && $quantityValue === '') continue;

			$lineId = $lineIdValue === '' ? null : filter_var($lineIdValue, FILTER_VALIDATE_INT);
			if ($lineIdValue !== '' && ($lineId === false || !isset($existingById[(int) $lineId]) || isset($seenLineIds[(int) $lineId]))) {
				$errors['lines.' . $index . '.product_id'] = 'Cette ligne de commande est invalide.';
				continue;
			}
			if ($lineId !== null) $seenLineIds[(int) $lineId] = true;
			$productId = filter_var($productValue, FILTER_VALIDATE_INT);
			$quantity = filter_var($quantityValue, FILTER_VALIDATE_INT);
			if ($productId === false || $productId < 1) {
				$errors['lines.' . $index . '.product_id'] = 'Sélectionnez un produit pour cette ligne.';
				continue;
			}
			if ($quantity === false || $quantity < 1 || $quantity > 9999) {
				$errors['lines.' . $index . '.quantity'] = 'La quantité doit être comprise entre 1 et 9 999.';
				continue;
			}
			$product = $productModel->find((int) $productId);
			if ($product === null) {
				$errors['lines.' . $index . '.product_id'] = 'Ce produit n’existe plus dans le catalogue.';
				continue;
			}
			$lineItems[] = [
				'line_id' => $lineId === null ? null : (int) $lineId,
				'product_id' => (int) $productId,
				'quantity' => (int) $quantity,
				'unit_price' => $lineId !== null && (int) $existingById[(int) $lineId]['product_id'] === (int) $productId
					? (float) $existingById[(int) $lineId]['unit_price']
					: (float) $product['price']
			];
		}

		if ($lineItems === [] && !isset($errors['lines'])) $errors['lines'] = 'Une commande doit contenir au moins une ligne.';
		if ($errors !== []) {
			$displayLines = $this->trimEmptyLines($oldLines);
			$this->renderCreateForm($user, $displayLines, ['client_id' => $order['client_id'], 'lines' => $displayLines], $errors, $order);
			return;
		}

		$db = $this->app->db();
		try {
			$db->beginTransaction();
			$keptIds = [];
			foreach ($lineItems as $line) {
				if ($line['line_id'] === null) {
					$lineModel->create($line + ['order_id' => $id]);
				} else {
					$lineModel->update($line['line_id'], $id, $line);
					$keptIds[] = $line['line_id'];
				}
			}
			foreach ($existingLines as $existingLine) {
				if (!in_array((int) $existingLine['id'], $keptIds, true)) {
					$lineModel->deleteFromOrder((int) $existingLine['id'], $id);
				}
			}
			$orderModel->recalculateTotal($id);
			$db->commit();
		} catch (Throwable $exception) {
			if ($db->inTransaction()) $db->rollBack();
			error_log('[OrderController::update] ' . $exception);
			$this->setFlash('danger', 'La commande n’a pas pu être mise à jour. Aucune modification n’a été conservée.');
			$this->app->redirect('/app/commandes/' . $id . '/modifier');
			return;
		}

		$this->setFlash('success', 'Les lignes et le total de la commande ont été mis à jour.');
		$this->app->redirect('/app/commandes/' . $id);
	}

	public function show($id): void {
		$user = $this->requireAccess(self::ALLOWED_ROLES);
		if ($user === null) return;
		$this->ensureOrderSchema();

		$id = (int) $id;
		$orderModel = new OrderModel($this->app->db());
		$order = $orderModel->findWithClient($id);
		if ($order === null) {
			$this->notFound();
			return;
		}
		if (!$this->canViewOrder($user, $order)) {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return;
		}

		$this->renderPage('commandes', true, 'commandes/detail', [], [
			'authUser' => $user,
			'csrfToken' => $this->csrfToken(),
			'order' => $order,
			'lines' => (new OrderLineModel($this->app->db()))->findByOrderWithProduct($id),
			'canEdit' => $this->canEditOrder($user, $order),
			'statusChanges' => $this->availableStatusChanges($user, $order)
		]);
	}

	public function updateStatus($id): void {
		$user = $this->requireAccess(self::ALLOWED_ROLES);
		if ($user === null) return;
		$this->ensureOrderSchema();
		$id = (int) $id;

		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/commandes');
			return;
		}
		$status = $this->postValue('status');
		$orderModel = new OrderModel($this->app->db());
		$order = $orderModel->find($id);
		if ($order === null) {
			$this->notFound();
			return;
		}
		if (!in_array($status, $this->availableStatusChanges($user, $order), true)) {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return;
		}

		$orderModel->updateStatus($id, $status);
		$this->setFlash('success', 'Le statut de la commande a été mis à jour.');
		$this->app->redirect('/app/commandes/' . $id);
	}

	public function delete($id): void {
		$id = (int) $id;
		$user = $this->requireAccess(self::STAFF_ROLES);
		if ($user === null) return;
		if (!$this->hasValidCsrfToken()) { $this->setFlash('danger', 'Votre session a expiré.'); $this->app->redirect('/app/commandes'); return; }
		try { (new OrderModel($this->app->db()))->delete($id); $this->setFlash('success', 'La commande a été supprimée.'); }
		catch (\RuntimeException $exception) { $this->setFlash('danger', 'Impossible de supprimer cette commande.'); }
		$this->app->redirect('/app/commandes');
	}

	public function forceDelete($id): void {
		$id = (int) $id;
		if ($this->requireAccess([ 'Administrateur' ]) === null) return;
		if (!$this->hasValidCsrfToken()) { $this->setFlash('danger', 'Votre session a expiré.'); $this->app->redirect('/app/commandes'); return; }
		try { (new OrderModel($this->app->db()))->forceDelete($id); $this->setFlash('success', 'La commande a été supprimée définitivement.'); }
		catch (\RuntimeException $exception) { $this->setFlash('danger', 'Suppression définitive impossible.'); }
		$this->app->redirect('/app/commandes');
	}

	private function renderCreateForm(array $user, array $lines, array $old, array $errors, ?array $order = null): void {
		$this->renderPage('nouvelle-commande', true, 'commandes/creer', [], [
			'authUser' => $user,
			'csrfToken' => $this->csrfToken(),
			'clients' => (new ClientModel($this->app->db()))->all(),
			'products' => (new ProductModel($this->app->db()))->all(),
			'lines' => $lines,
			'old' => $old,
			'errors' => $errors,
			'order' => $order,
			'editing' => $order !== null
		]);
	}

	private function emptyLines(int $count = self::LINE_SLOTS): array {
		return array_fill(0, $count, ['product_id' => '', 'quantity' => '']);
	}

	private function trimEmptyLines(array $lines): array {
		while (count($lines) > 1) {
			$lastLine = end($lines);
			if (($lastLine['product_id'] ?? '') !== '' || ($lastLine['quantity'] ?? '') !== '') break;
			array_pop($lines);
		}
		return array_values($lines);
	}

	private function canViewOrder(array $user, array $order): bool {
		return in_array($user['role'], self::STAFF_ROLES, true)
			|| (int) $order['user_id'] === (int) $user['id'];
	}

	private function canEditOrder(array $user, array $order): bool {
		return $order['status'] === 'draft'
			&& (in_array($user['role'], self::STAFF_ROLES, true)
				|| (int) $order['user_id'] === (int) $user['id']);
	}

	private function availableStatusChanges(array $user, array $order): array {
		if (in_array($user['role'], self::STAFF_ROLES, true)) {
			return match ($order['status']) {
				'draft' => ['validated', 'cancelled'],
				'validated' => ['delivered', 'cancelled'],
				default => []
			};
		}

		return (int) $order['user_id'] === (int) $user['id'] && $order['status'] === 'draft'
			? ['cancelled']
			: [];
	}

	private function requireAccess(array $allowedRoles): ?array {
		$user = $_SESSION['hotel_user'] ?? null;
		if (!is_array($user)) {
			$this->app->redirect('/connexion');
			return null;
		}

		$userId = filter_var($user['id'] ?? null, FILTER_VALIDATE_INT);
		if ($userId === false || $userId < 1) {
			unset($_SESSION['hotel_user']);
			$this->setFlash('danger', 'Votre session a expiré. Reconnectez-vous avant de continuer.');
			$this->app->redirect('/connexion');
			return null;
		}

		$statement = $this->app->db()->prepare(
			'SELECT user.id, user.username, user.email, role.label AS role
			FROM user INNER JOIN role ON role.id = user.role_id
			WHERE user.id = ? LIMIT 1'
		);
		$statement->execute([(int) $userId]);
		$databaseUser = $statement->fetch(PDO::FETCH_ASSOC);
		if ($databaseUser === false) {
			unset($_SESSION['hotel_user']);
			$this->setFlash('danger', 'Votre compte n’existe plus dans la base. Reconnectez-vous.');
			$this->app->redirect('/connexion');
			return null;
		}

		$user = [
			'id' => (int) $databaseUser['id'],
			'username' => $databaseUser['username'],
			'email' => $databaseUser['email'],
			'role' => $databaseUser['role']
		];
		$_SESSION['hotel_user'] = $user;
		if (!in_array($user['role'], $allowedRoles, true)) {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return null;
		}
		return $user;
	}

	private function hasValidCsrfToken(): bool {
		$submitted = $this->postValue('csrf_token');
		return isset($_SESSION['hotel_csrf']) && $submitted !== ''
			&& hash_equals($_SESSION['hotel_csrf'], $submitted);
	}

	private function postValue(string $key): string {
		return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
	}

	private function setFlash(string $type, string $message): void {
		$_SESSION['hotel_flash'] = ['type' => $type, 'message' => $message];
	}

	private function notFound(): void {
		$this->app->response()->status(404);
		$this->renderPublicPage('introuvable', 'erreurs/introuvable');
	}

	private function ensureOrderSchema(): void {
		$db = $this->app->db();
		$columns = $db->query('PRAGMA table_info("order")')->fetchAll(PDO::FETCH_ASSOC);
		if ($columns === []) {
			$sqlPath = dirname(__DIR__, 2) . '/database/order.sql';
			$sql = (string) file_get_contents($sqlPath);
			foreach (explode(';', $sql) as $statement) {
				if (trim($statement) !== '') $db->exec($statement);
			}
			$columns = $db->query('PRAGMA table_info("order")')->fetchAll(PDO::FETCH_ASSOC);
		}
		$columnNames = array_column($columns, 'name');
		if (!in_array('user_id', $columnNames, true)) {
			$db->exec('ALTER TABLE "order" ADD COLUMN user_id INTEGER REFERENCES user(id)');
		}
		$lineTable = $db->query("SELECT name FROM sqlite_master WHERE type = 'table' AND name = 'order_line'")->fetchColumn();
		if ($lineTable === false) {
			$db->exec('CREATE TABLE order_line (
				id INTEGER PRIMARY KEY AUTOINCREMENT,
				order_id INTEGER NOT NULL REFERENCES "order"(id) ON DELETE CASCADE,
				product_id INTEGER NOT NULL REFERENCES product(id),
				quantity INTEGER NOT NULL CHECK (quantity > 0),
				unit_price NUMERIC(10, 2) NOT NULL CHECK (unit_price >= 0)
			)');
		}
	}
}
