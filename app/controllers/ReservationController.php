<?php

namespace app\controllers;

use app\models\ClientModel;
use app\models\ReservationModel;

class ReservationController extends BaseController {

	private function requireAccess(): ?array {
		$user = $_SESSION['hotel_user'] ?? null;
		if (!is_array($user)) {
			$this->app->redirect('/connexion');
			return null;
		}
		if (!in_array($user['role'] ?? '', [ 'Utilisateur', 'Gestionnaire' ], true)) {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return null;
		}
		return $user;
	}

	public function index() {
		if ($this->requireAccess() === null) return;

		$request = $this->app->request();
		$search = trim((string) ($request->query->search ?? ''));
		$date = trim((string) ($request->query->date ?? ''));
		$page = max(1, (int) ($request->query->page ?? 1));
		if ($date !== '' && !$this->isValidDate($date)) $date = '';
		$perPage = 10;

		$model = new ReservationModel($this->app->db());
		$total = $model->count([ 'search' => $search, 'date' => $date ]);
		$totalPages = max(1, (int) ceil($total / $perPage));
		$page = min($page, $totalPages);

		$this->renderAppPage('reservations', 'reservations/liste', [
			'reservations' => $model->paginate($page, $perPage, [ 'search' => $search, 'date' => $date ]),
			'search' => $search,
			'dateFilter' => $date,
			'page' => $page,
			'totalPages' => $totalPages,
			'total' => $total,
			'perPage' => $perPage
		]);
	}

	public function createForm() {
		$user = $this->requireAccess();
		if ($user === null) return;

		$old = [
			'client_id' => '',
			'room_id' => '',
			'date_start' => date('Y-m-d'),
			'date_end' => ''
		];

		$this->renderAppPage('nouvelle-reservation', 'reservations/nouvelle', [
			'reservation' => null,
			'rooms' => (new ReservationModel($this->app->db()))->availableRooms(),
			'clients' => (new ClientModel($this->app->db()))->all(),
			'errors' => [],
			'old' => $old
		]);
	}

	public function store() {
		$user = $this->requireAccess();
		if ($user === null) return;
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/reservations/nouvelle');
			return;
		}

		$this->save(null, $user);
	}

	public function editForm($id) {
		$id = (int) $id;
		$user = $this->requireAccess();
		if ($user === null) return;
		if (($user['role'] ?? '') !== 'Gestionnaire') {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return;
		}

		$model = new ReservationModel($this->app->db());
		$reservation = $model->find($id);
		if ($reservation === null) {
			$this->app->response()->status(404);
			$this->renderPublicPage('introuvable', 'erreurs/introuvable');
			return;
		}

		$this->renderAppPage('nouvelle-reservation', 'reservations/nouvelle', [
			'reservation' => $reservation,
			'rooms' => $model->availableRooms($id),
			'clients' => (new ClientModel($this->app->db()))->all(),
			'errors' => [],
			'old' => [
				'client_id' => (string) $reservation['client_id'],
				'room_id' => (string) $reservation['room_id'],
				'date_start' => $reservation['date_start'],
				'date_end' => $reservation['date_end'] ?? ''
			]
		]);
	}

	public function update($id) {
		$id = (int) $id;
		$user = $this->requireAccess();
		if ($user === null) return;
		if (($user['role'] ?? '') !== 'Gestionnaire') {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return;
		}
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/reservations/' . $id . '/modifier');
			return;
		}
		$this->save($id, $user);
	}

	public function delete($id) {
		$id = (int) $id;
		$user = $this->requireAccess();
		if ($user === null) return;
		if (($user['role'] ?? '') !== 'Gestionnaire') {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return;
		}
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/reservations');
			return;
		}

		try {
			(new ReservationModel($this->app->db()))->delete($id);
			$this->setFlash('success', 'La réservation a été annulée.');
		} catch (\Throwable $exception) {
			$this->setFlash('danger', 'Impossible d’annuler cette réservation.');
		}
		$this->app->redirect('/app/reservations');
	}

	public function forceDelete($id): void {
		$id = (int) $id;
		$user = $_SESSION['hotel_user'] ?? null;
		if (!is_array($user) || ($user['role'] ?? '') !== 'Administrateur') {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return;
		}
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/reservations');
			return;
		}
		try {
			(new ReservationModel($this->app->db()))->forceDelete($id);
			$this->setFlash('success', 'La réservation a été supprimée définitivement.');
		} catch (\Throwable $exception) {
			$this->setFlash('danger', 'Suppression définitive impossible.');
		}
		$this->app->redirect('/app/reservations');
	}

	private function save(?int $id, array $user): void {
		$model = new ReservationModel($this->app->db());
		$clientModel = new ClientModel($this->app->db());
		$old = [
			'client_id' => trim($this->postValue('client_id')),
			'room_id' => trim($this->postValue('room_id')),
			'date_start' => trim($this->postValue('date_start')),
			'date_end' => trim($this->postValue('date_end'))
		];
		$errors = [];

		$clientId = filter_var($old['client_id'], FILTER_VALIDATE_INT);
		if ($clientId === false || $clientId < 1 || $clientModel->find((int) $clientId) === null) {
			$errors['client_id'] = 'Choisissez un client valide.';
		}
		$roomId = filter_var($old['room_id'], FILTER_VALIDATE_INT);
		if ($roomId === false) {
			$errors['room_id'] = 'Choisissez une chambre valide.';
		} else {
			$currentRoom = $model->findRoom((int) $roomId);
			$currentReservation = $id !== null ? $model->find($id) : null;
			$isEditingCurrentRoom = $currentReservation !== null && (int) $currentReservation['room_id'] === (int) $roomId;
			if ($currentRoom === null || (!in_array($currentRoom['status'], [ 'Disponible', 'Réservée' ], true) && !$isEditingCurrentRoom)) {
				$errors['room_id'] = 'Cette chambre n’est pas disponible.';
			}
		}
		if (!$this->isValidDate($old['date_start'])) {
			$errors['date_start'] = 'La date de début est invalide.';
		}
		$dateEnd = $old['date_end'] !== '' ? $old['date_end'] : null;
		if ($dateEnd !== null && !$this->isValidDate($dateEnd)) {
			$errors['date_end'] = 'La date de fin est invalide.';
		} elseif ($dateEnd !== null && $dateEnd <= $old['date_start']) {
			$errors['date_end'] = 'La date de fin doit être postérieure à la date de début.';
		}
		if ($roomId !== false && $this->isValidDate($old['date_start']) && $model->overlaps((int) $roomId, $old['date_start'], $dateEnd, $id)) {
			$errors['room_id'] = 'Cette chambre est déjà réservée sur cette période.';
		}

		if ($errors !== []) {
			$reservation = $id !== null ? $model->find($id) : null;
			$this->renderAppPage('nouvelle-reservation', 'reservations/nouvelle', [
				'reservation' => $reservation,
				'rooms' => $model->availableRooms($id),
				'clients' => $clientModel->all(),
				'errors' => $errors,
				'old' => $old
			]);
			return;
		}

		$data = [
			'room_id' => (int) $roomId,
			'client_id' => (int) $clientId,
			'user_id' => (int) $user['id'],
			'date_start' => $old['date_start'],
			'date_end' => $dateEnd
		];

		try {
			if ($id === null) {
				$model->create($data);
				$this->setFlash('success', 'La réservation a été créée avec succès.');
			} else {
				$model->update($id, $data);
				$this->setFlash('success', 'La réservation a été modifiée avec succès.');
			}
		} catch (\Throwable $exception) {
			$this->renderAppPage('nouvelle-reservation', 'reservations/nouvelle', [
				'reservation' => $id !== null ? $model->find($id) : null,
				'rooms' => $model->availableRooms($id),
				'clients' => $clientModel->all(),
				'errors' => [ 'form' => 'Une erreur est survenue lors de l’enregistrement.' ],
				'old' => $old
			]);
			return;
		}
		$this->app->redirect('/app/reservations');
	}

	private function renderAppPage(string $page, string $view, array $data): void {
		$user = $_SESSION['hotel_user'];
		$routeAccess = [
			'reservations' => [ 'Utilisateur', 'Gestionnaire' ],
			'nouvelle-reservation' => [ 'Utilisateur', 'Gestionnaire' ]
		];
		$this->renderPage($page, true, $view, $routeAccess, $data + [
			'authUser' => $user,
			'csrfToken' => $this->csrfToken()
		]);
	}

	private function hasValidCsrfToken(): bool {
		$submitted = $this->postValue('csrf_token');
		return isset($_SESSION['hotel_csrf'])
			&& $submitted !== ''
			&& hash_equals($_SESSION['hotel_csrf'], $submitted);
	}

	private function postValue(string $key): string {
		return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
	}

	private function isValidDate(string $value): bool {
		if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) return false;
		$date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
		return $date !== false && $date->format('Y-m-d') === $value;
	}

	private function setFlash(string $type, string $message): void {
		$_SESSION['hotel_flash'] = [ 'type' => $type, 'message' => $message ];
	}
}
