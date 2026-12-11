<?php

namespace app\controllers;

use flight\Engine;

abstract class BaseController {

	protected Engine $app;

	public function __construct(Engine $app) {
		$this->app = $app;
	}

	protected function renderPage($page, $isApp, $view, array $routeAccess = [], array $viewData = []) {
		if (!$isApp) {
			\Tracy\Debugger::$showBar = false;
		}

		$viewPath = $isApp
			? $this->applicationViewPath((string) $view)
			: dirname(__DIR__) . '/views/pages/' . $view . '.php';

		$flashMessage = $_SESSION['hotel_flash'] ?? null;
		unset($_SESSION['hotel_flash']);

		$this->app->render($isApp ? 'layouts/app' : 'layouts/public', [
			'page' => $page,
			'view' => $view,
			'viewPath' => $viewPath,
			'routeAccess' => $routeAccess,
			'nonce' => $this->app->get('csp_nonce'),
			'flashMessage' => $flashMessage
		] + $viewData);
	}

	private function applicationViewPath(string $view): string {
		$roleFolders = [
			'Utilisateur' => 'utilisateur',
			'Gestionnaire' => 'gestionnaire',
			'Administrateur' => 'administrateur'
		];
		$role = $_SESSION['hotel_user']['role'] ?? '';
		$roleFolder = $roleFolders[$role] ?? 'utilisateur';
		$viewNames = [
			'tableau-de-bord/index' => 'dashboard',
			'clients/liste' => 'clients',
			'clients/detail' => 'client-detail',
			'clients/formulaire' => 'client-form',
			'produits/liste' => 'produits',
			'produits/produit-detail' => 'produit-detail',
			'produits/produit-form' => 'produit-form',
			'stocks/liste' => 'stocks',
			'stocks/formulaire' => 'stock-form',
			'reservations/liste' => 'reservations',
			'reservations/nouvelle' => 'reservation-form',
			'chambres/liste' => 'chambres',
			'commandes/liste' => 'commandes',
			'commandes/detail' => 'commande-detail',
			'commandes/creer' => 'commande-form',
			'types-de-chambre/index' => 'types-de-chambre',
			'etages/index' => 'etages',
			'statuts/index' => 'statuts',
			'mobilier/index' => 'mobilier',
			'utilisateurs/liste' => 'utilisateurs',
			'roles-et-droits/index' => 'roles-et-droits',
			'profil/index' => 'profil'
		];
		$filename = $viewNames[$view] ?? basename($view);
		$roleView = dirname(__DIR__) . '/views/' . $roleFolder . '/' . $filename . '.php';

		return is_file($roleView)
			? $roleView
			: dirname(__DIR__) . '/views/pages/' . $view . '.php';
	}

	protected function renderPublicPage($page, $view, array $viewData = []) {
		$flashMessage = $_SESSION['hotel_flash'] ?? null;
		unset($_SESSION['hotel_flash']);

		$this->renderPage($page, false, $view, [], $viewData + [
			'csrfToken' => $this->csrfToken(),
			'currentUser' => $_SESSION['hotel_user'] ?? null,
			'flashMessage' => $flashMessage
		]);
	}

	protected function csrfToken() {
		if (empty($_SESSION['hotel_csrf'])) {
			$_SESSION['hotel_csrf'] = bin2hex(random_bytes(32));
		}

		return $_SESSION['hotel_csrf'];
	}
}
