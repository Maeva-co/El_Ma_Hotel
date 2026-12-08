<?php

namespace app\controllers;

use app\models\Room;
use app\models\RoomType;

class RoomController extends BaseController {

	public function catalogue() {
		$roomTypes = new RoomType($this->app->db());

		$this->renderPublicPage('chambres', 'chambres/catalogue', [
			'roomTypes' => $roomTypes->findPublicCatalog()
		]);
	}

	public function show($id) {
		$roomTypeModel = new RoomType($this->app->db());
		$roomType = $roomTypeModel->findPublicById((int) $id);

		if ($roomType === null) {
			$this->app->response()->status(404);
			$this->renderPublicPage('chambres', 'erreurs/introuvable');
			return;
		}

		$roomModel = new Room($this->app->db());
		$this->renderPublicPage('chambres-detail', 'chambres/fiche', [
			'roomType' => $roomType,
			'rooms' => $roomModel->findPublicByTypeId((int) $id),
			'furniture' => $roomModel->findFurnitureByTypeId((int) $id)
		]);
	}
}
