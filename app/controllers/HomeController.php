<?php

namespace app\controllers;

use app\models\RoomType;

class HomeController extends BaseController {

	public function index() {
		$roomTypes = new RoomType($this->app->db());

		$this->renderPublicPage('accueil', 'accueil/index', [
			'roomTypes' => $roomTypes->findPublicCatalog()
		]);
	}
}
