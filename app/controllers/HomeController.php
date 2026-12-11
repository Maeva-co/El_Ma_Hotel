<?php

namespace app\controllers;

use app\models\RoomTypeModel;

class HomeController extends BaseController {

	public function index() {
		$roomTypes = new RoomTypeModel($this->app->db());

		$this->renderPublicPage('accueil', 'accueil/index', [
			'roomTypes' => $roomTypes->findPublicCatalog()
		]);
	}
}
