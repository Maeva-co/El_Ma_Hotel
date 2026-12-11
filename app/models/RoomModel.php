<?php

namespace app\models;

use PDO;

class RoomModel {

	private PDO $db;

	public function __construct(PDO $db) {
		$this->db = $db;
	}

	public function findPublicByTypeId(int $roomTypeId): array {
		$statement = $this->db->prepare(
			'SELECT room.number, room.image, floor.label AS floor
			FROM room
			INNER JOIN floor ON floor.id = room.floor_id
			WHERE room.room_type_id = ?
			ORDER BY room.number'
		);
		$statement->execute([ $roomTypeId ]);

		return $statement->fetchAll(PDO::FETCH_ASSOC);
	}

	public function findFurnitureByTypeId(int $roomTypeId): array {
		$statement = $this->db->prepare(
			'SELECT DISTINCT furniture.label
			FROM room
			INNER JOIN room_furniture ON room_furniture.room_id = room.id
			INNER JOIN furniture ON furniture.id = room_furniture.furniture_id
			WHERE room.room_type_id = ?
			ORDER BY furniture.label'
		);
		$statement->execute([ $roomTypeId ]);

		return array_column($statement->fetchAll(PDO::FETCH_ASSOC), 'label');
	}
}
