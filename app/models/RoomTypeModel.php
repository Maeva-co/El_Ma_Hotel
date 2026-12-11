<?php

namespace app\models;

use PDO;

class RoomTypeModel {

	private PDO $db;

	public function __construct(PDO $db) {
		$this->db = $db;
	}

	public function findPublicCatalog(): array {
		$statement = $this->db->prepare(
			'SELECT room_type.id, room_type.label, MIN(room.image) AS image,
				COUNT(DISTINCT room.id) AS room_count,
				GROUP_CONCAT(DISTINCT furniture.label) AS amenities
			FROM room_type
			LEFT JOIN room ON room.room_type_id = room_type.id
			LEFT JOIN room_furniture ON room_furniture.room_id = room.id
			LEFT JOIN furniture ON furniture.id = room_furniture.furniture_id
			GROUP BY room_type.id
			ORDER BY room_type.id'
		);
		$statement->execute();
		$roomTypes = $statement->fetchAll(PDO::FETCH_ASSOC);

		$descriptions = [
			'Chambre Classique' => 'Un espace accueillant et fonctionnel, pensé pour un séjour en toute simplicité.',
			'Chambre Supérieure' => 'Un confort supplémentaire et une atmosphère douce pour profiter pleinement du séjour.',
			'Suite Atlas' => 'Un écrin généreux et raffiné, idéal pour s’offrir une parenthèse privilégiée.'
		];

		foreach ($roomTypes as &$roomType) {
			$roomType['description'] = $descriptions[$roomType['label']]
				?? 'Un espace confortable et soigneusement aménagé pour votre séjour.';
		}
		unset($roomType);

		return $roomTypes;
	}

	public function findPublicById(int $id): ?array {
		$statement = $this->db->prepare(
			'SELECT id, label FROM room_type WHERE id = ?'
		);
		$statement->execute([ $id ]);
		$roomType = $statement->fetch(PDO::FETCH_ASSOC);

		return $roomType === false ? null : $roomType;
	}
}
