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

		$flashMessage = $_SESSION['hotel_flash'] ?? null;
		unset($_SESSION['hotel_flash']);

		$this->app->render($isApp ? 'layouts/app' : 'layouts/public', [
			'page' => $page,
			'view' => $view,
			'routeAccess' => $routeAccess,
			'nonce' => $this->app->get('csp_nonce'),
			'flashMessage' => $flashMessage
		] + $viewData);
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
