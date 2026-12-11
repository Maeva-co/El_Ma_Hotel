<?php

namespace app\controllers;

use app\models\ProductModel;
use app\models\StockModel;
use PDOException;

class StockController extends BaseController {

	private const ALLOWED_ROLES = [ 'Gestionnaire', 'Administrateur' ];

	public function index(): void {
		if ($this->requireAccess() === null) return;

		$searchValue = $this->app->request()->query->search ?? '';
		$search = is_string($searchValue) ? trim($searchValue) : '';
		$sortValue = $this->app->request()->query->sort ?? 'name';
		$directionValue = $this->app->request()->query->direction ?? 'asc';
		$sort = is_string($sortValue) && in_array($sortValue, ['name', 'category', 'quantity', 'date'], true) ? $sortValue : 'name';
		$direction = is_string($directionValue) && $directionValue === 'desc' ? 'desc' : 'asc';
		$dateValue = $this->app->request()->query->date ?? '';
		$dateFilter = is_string($dateValue) ? trim($dateValue) : '';
		if ($dateFilter !== '' && (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $dateFilter, $matches) || !checkdate((int) $matches[2], (int) $matches[3], (int) $matches[1]))) {
			$dateFilter = '';
		}
		$products = (new StockModel($this->app->db()))->getProductsInStock($search, $sort, $direction, $dateFilter);

		$this->renderStockPage('stocks/liste', [
			'products' => $products,
			'search' => $search,
			'sort' => $sort,
			'direction' => $direction,
			'dateFilter' => $dateFilter
		]);
	}

	public function createForm(): void {
		if ($this->requireAccess() === null) return;

		$this->renderStockForm([
			'product_id' => '',
			'quantity' => ''
		], []);
	}

	public function store(): void {
		if ($this->requireAccess() === null) return;
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/stocks/nouveau');
			return;
		}

		$old = [
			'product_id' => trim($this->postValue('product_id')),
			'quantity' => trim($this->postValue('quantity'))
		];
		$productId = filter_var($old['product_id'], FILTER_VALIDATE_INT);
		$quantity = filter_var($old['quantity'], FILTER_VALIDATE_INT);
		$errors = [];

		if ($productId === false || $productId < 1
			|| (new ProductModel($this->app->db()))->find((int) $productId) === null) {
			$errors['product_id'] = 'Choisissez un produit valide.';
		}
		if ($quantity === false || $quantity < 1) {
			$errors['quantity'] = 'La quantité doit être un entier supérieur à zéro.';
		}

		if ($errors !== []) {
			$this->renderStockForm($old, $errors);
			return;
		}

		try {
			(new StockModel($this->app->db()))->addArrival((int) $productId, (int) $quantity);
		} catch (PDOException $exception) {
			$this->renderStockForm($old, [
				'form' => 'Une erreur est survenue pendant l’enregistrement de l’arrivage.'
			]);
			return;
		}

		$this->setFlash('success', 'Le nouvel arrivage a été enregistré.');
		$this->app->redirect('/app/stocks');
	}

	private function requireAccess(): ?array {
		$user = $_SESSION['hotel_user'] ?? null;
		if (!is_array($user)) {
			$this->app->redirect('/connexion');
			return null;
		}
		if (!in_array($user['role'] ?? '', self::ALLOWED_ROLES, true)) {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return null;
		}

		return $user;
	}

	private function renderStockPage(string $view, array $data): void {
		$this->renderPage('stocks', true, $view, [], $data + [
			'authUser' => $_SESSION['hotel_user'],
			'csrfToken' => $this->csrfToken()
		]);
	}

	private function renderStockForm(array $old, array $errors): void {
		$this->renderStockPage('stocks/formulaire', [
			'products' => (new ProductModel($this->app->db()))->all(),
			'old' => $old,
			'errors' => $errors
		]);
	}

	private function hasValidCsrfToken(): bool {
		$submitted = $this->postValue('csrf_token');
		return isset($_SESSION['hotel_csrf'])
			&& $submitted !== ''
			&& hash_equals($_SESSION['hotel_csrf'], $submitted);
	}

	private function postValue(string $key): string {
		return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
	}

	private function setFlash(string $type, string $message): void {
		$_SESSION['hotel_flash'] = [ 'type' => $type, 'message' => $message ];
	}
}