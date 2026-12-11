<?php

namespace app\controllers;

use app\models\CategoryModel;
use app\models\ProductModel;
use PDOException;

class ProductController extends BaseController {

	private const READ_ROLES = [ 'Utilisateur', 'Gestionnaire', 'Administrateur' ];
	private const WRITE_ROLES = [ 'Gestionnaire', 'Administrateur' ];

	public function index(): void {
		$user = $this->requireAccess(self::READ_ROLES);
		if ($user === null) return;

		$sortValue = $this->app->request()->query->sort ?? 'name';
		$directionValue = $this->app->request()->query->direction ?? 'asc';
		$sort = is_string($sortValue) && in_array($sortValue, ['name', 'price', 'category'], true) ? $sortValue : 'name';
		$direction = is_string($directionValue) && $directionValue === 'desc' ? 'desc' : 'asc';
		$searchValue = $this->app->request()->query->search ?? '';
		$search = is_string($searchValue) ? trim($searchValue) : '';

		$categoryValue = $this->app->request()->query->category_id ?? '';
		$categoryId = filter_var($categoryValue, FILTER_VALIDATE_INT);
		$categoryId = $categoryId !== false && $categoryId > 0 ? $categoryId : 0;

		$categoryModel = new CategoryModel($this->app->db());
		$categories = $categoryModel->all();
		if ($categoryId > 0 && $categoryModel->find($categoryId) === null) {
			$categoryId = 0;
		}

		$productsByCategory = [];
		foreach ((new ProductModel($this->app->db()))->all($sort, $direction, $search, $categoryId) as $product) {
			$productsByCategory[(int) $product['category_id']][] = $product;
		}

		if ($sort === 'category') {
			usort($categories, static function (array $first, array $second) use ($direction): int {
				$result = strcasecmp((string) $first['label'], (string) $second['label']);
				return $direction === 'desc' ? -$result : $result;
			});
		}

		$this->renderProductPage('produits/liste', [
			'categories' => $categories,
			'productsByCategory' => $productsByCategory,
			'sort' => $sort,
			'direction' => $direction,
			'search' => $search,
			'categoryFilter' => $categoryId,
			'canWrite' => in_array($user['role'] ?? '', self::WRITE_ROLES, true)
		]);
	}

	public function show($id): void {
		$id = (int) $id;
		if ($this->requireAccess(self::READ_ROLES) === null) return;

		$product = (new ProductModel($this->app->db()))->find($id);
		if ($product === null) {
			$this->notFound();
			return;
		}

		$this->renderProductPage('produits/produit-detail', [
			'product' => $product,
			'canWrite' => in_array($_SESSION['hotel_user']['role'] ?? '', self::WRITE_ROLES, true)
		]);
	}

	public function createForm(): void {
		if ($this->requireAccess(self::WRITE_ROLES) === null) return;

		$this->renderProductForm(null, [
			'category_id' => '',
			'name' => '',
			'description' => '',
			'price' => ''
		], []);
	}

	public function store(): void {
		if ($this->requireAccess(self::WRITE_ROLES) === null) return;
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/produits/nouveau');
			return;
		}

		$this->save(null);
	}

	public function editForm($id): void {
		$id = (int) $id;
		if ($this->requireAccess(self::WRITE_ROLES) === null) return;

		$product = (new ProductModel($this->app->db()))->find($id);
		if ($product === null) {
			$this->notFound();
			return;
		}

		$this->renderProductForm($product, [
			'category_id' => (string) $product['category_id'],
			'name' => $product['name'],
			'description' => $product['description'] ?? '',
			'price' => (string) $product['price']
		], []);
	}

	public function update($id): void {
		$id = (int) $id;
		if ($this->requireAccess(self::WRITE_ROLES) === null) return;
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/produits/' . $id . '/modifier');
			return;
		}

		$this->save($id);
	}

	public function delete($id): void {
		$id = (int) $id;
		if ($this->requireAccess(self::WRITE_ROLES) === null) return;
		if (!$this->hasValidCsrfToken()) { $this->setFlash('danger', 'Votre session a expiré.'); $this->app->redirect('/app/produits'); return; }
		try { (new ProductModel($this->app->db()))->delete($id); $this->setFlash('success', 'Le produit a été supprimé.'); }
		catch (\RuntimeException $exception) { $this->setFlash('danger', 'Impossible de supprimer ce produit.'); }
		$this->app->redirect('/app/produits');
	}

	public function forceDelete($id): void {
		$id = (int) $id;
		if ($this->requireAccess([ 'Administrateur' ]) === null) return;
		if (!$this->hasValidCsrfToken()) { $this->setFlash('danger', 'Votre session a expiré.'); $this->app->redirect('/app/produits'); return; }
		try { (new ProductModel($this->app->db()))->forceDelete($id); $this->setFlash('success', 'Le produit a été supprimé définitivement.'); }
		catch (\RuntimeException $exception) { $this->setFlash('danger', 'Suppression définitive impossible : le produit est peut-être lié à une commande.'); }
		$this->app->redirect('/app/produits');
	}

	private function save(?int $id): void {
		$productModel = new ProductModel($this->app->db());
		$categoryModel = new CategoryModel($this->app->db());
		$old = [
			'category_id' => trim($this->postValue('category_id')),
			'name' => trim($this->postValue('name')),
			'description' => trim($this->postValue('description')),
			'price' => trim($this->postValue('price'))
		];
		$errors = [];
		$categoryId = filter_var($old['category_id'], FILTER_VALIDATE_INT);
		$price = filter_var($old['price'], FILTER_VALIDATE_INT);

		if ($old['name'] === '' || mb_strlen($old['name']) > 255) {
			$errors['name'] = 'Le nom du produit est requis (255 caractères maximum).';
		}
		if ($categoryId === false || $categoryId < 1 || $categoryModel->find((int) $categoryId) === null) {
			$errors['category_id'] = 'Choisissez une catégorie valide.';
		}
		if ($price === false || $price < 0) {
			$errors['price'] = 'Saisissez un prix entier positif ou nul.';
		}

		if ($errors !== []) {
			$product = $id === null ? null : $productModel->find($id);
			if ($id !== null && $product === null) {
				$this->notFound();
				return;
			}
			$this->renderProductForm($product, $old, $errors);
			return;
		}

		$data = [
			'category_id' => (int) $categoryId,
			'name' => $old['name'],
			'description' => $old['description'] === '' ? null : $old['description'],
			'price' => (int) $price
		];

		try {
			if ($id === null) {
				$id = $productModel->create($data);
				$this->setFlash('success', 'Le produit a été créé.');
			} else {
				$productModel->update($id, $data);
				$this->setFlash('success', 'Le produit a été modifié.');
			}
		} catch (PDOException $exception) {
			$product = $id === null ? null : $productModel->find($id);
			$this->renderProductForm($product, $old, [
				'form' => 'Une erreur est survenue pendant l’enregistrement du produit.'
			]);
			return;
		}

		$this->app->redirect('/app/produits/' . $id);
	}

	private function renderProductForm(?array $product, array $old, array $errors): void {
		$this->renderProductPage('produits/produit-form', [
			'product' => $product,
			'categories' => (new CategoryModel($this->app->db()))->all(),
			'old' => $old,
			'errors' => $errors
		]);
	}

	private function requireAccess(array $allowedRoles): ?array {
		$user = $_SESSION['hotel_user'] ?? null;
		if (!is_array($user)) {
			$this->app->redirect('/connexion');
			return null;
		}
		if (!in_array($user['role'] ?? '', $allowedRoles, true)) {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return null;
		}

		return $user;
	}

	private function renderProductPage(string $view, array $data): void {
		$this->renderPage('produits', true, $view, [
			'produits' => self::READ_ROLES
		], $data + [
			'authUser' => $_SESSION['hotel_user'],
			'csrfToken' => $this->csrfToken()
		]);
	}

	private function notFound(): void {
		$this->app->response()->status(404);
		$this->renderProductPage('produits/introuvable', []);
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
