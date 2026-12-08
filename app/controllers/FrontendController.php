<?php

namespace app\controllers;

use flight\Engine;

class FrontendController {

	protected Engine $app;

	public function __construct(Engine $app) {
		$this->app = $app;
	}

	public function home() {
		$this->renderPage('accueil', false, 'accueil/index');
	}

	public function publicPage($page, $view = 'erreurs/introuvable') {
		$this->renderPage($page, false, $view);
	}

	public function dashboard() {
		$this->app->redirect('/app/tableau-de-bord');
	}

	public function application($page, $view, array $routeAccess) {
		$this->renderPage($page, true, $view, $routeAccess);
	}

	protected function renderPage($page, $isApp, $view, array $routeAccess = []) {
		$this->app->render($isApp ? 'layouts/app' : 'layouts/public', [
			'page' => $page,
			'view' => $view,
			'routeAccess' => $routeAccess,
			'nonce' => $this->app->get('csp_nonce')
		]);
	}
}
