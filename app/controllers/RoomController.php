<?php

namespace app\controllers;

use app\models\RoomModel;
use app\models\RoomTypeModel;

class RoomController extends BaseController {

	public function catalogue() {
		$roomTypes = new RoomTypeModel($this->app->db());

		$this->renderPublicPage('chambres', 'chambres/catalogue', [
			'roomTypes' => $roomTypes->findPublicCatalog()
		]);
	}

	public function show($id) {
		$roomTypeModel = new RoomTypeModel($this->app->db());
		$roomType = $roomTypeModel->findPublicById((int) $id);

		if ($roomType === null) {
			$this->app->response()->status(404);
			$this->renderPublicPage('chambres', 'erreurs/introuvable');
			return;
		}

		$roomModel = new RoomModel($this->app->db());
		$this->renderPublicPage('chambres-detail', 'chambres/fiche', [
			'roomType' => $roomType,
			'rooms' => $roomModel->findPublicByTypeId((int) $id),
			'furniture' => $roomModel->findFurnitureByTypeId((int) $id)
		]);
	}
}
