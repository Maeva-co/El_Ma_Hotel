<?php

namespace app\controllers;

use app\models\Category;
use app\models\Product;

class ProductController extends BaseController {

	private const ALLOWED_ROLES = [ 'Utilisateur', 'Gestionnaire', 'Administrateur' ];

	public function index(): void {
		$user = $_SESSION['hotel_user'] ?? null;
		if (!is_array($user)) {
			$this->app->redirect('/connexion');
			return;
		}
		if (!in_array($user['role'] ?? '', self::ALLOWED_ROLES, true)) {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return;
		}

		$categories = (new Category($this->app->db()))->all();
		$productsByCategory = [];
		foreach ((new Product($this->app->db()))->all() as $product) {
			$productsByCategory[(int) $product['category_id']][] = $product;
		}

		$this->renderPage('produits', true, 'produits/liste', [
			'produits' => self::ALLOWED_ROLES
		], [
			'authUser' => $user,
			'csrfToken' => $this->csrfToken(),
			'categories' => $categories,
			'productsByCategory' => $productsByCategory
		]);
	}
}
