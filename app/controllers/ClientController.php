<?php

namespace app\controllers;

use app\models\ClientModel;
use PDOException;

class ClientController extends BaseController {

	private const STAFF_ROLES = [ 'Utilisateur', 'Gestionnaire', 'Administrateur' ];
	private const DELETE_ROLES = [ 'Gestionnaire', 'Administrateur' ];

	public function index(): void {
		if ($this->requireAccess(self::STAFF_ROLES) === null) return;

		$request = $this->app->request();
		$searchValue = $request->query->search ?? '';
		$pageValue = $request->query->page ?? 1;
		$sortValue = $request->query->sort ?? 'name';
		$directionValue = $request->query->direction ?? 'asc';
		$search = is_string($searchValue) ? trim($searchValue) : '';
		$sort = is_string($sortValue) && in_array($sortValue, ['name', 'phone', 'reservations'], true) ? $sortValue : 'name';
		$direction = is_string($directionValue) && $directionValue === 'desc' ? 'desc' : 'asc';
		$page = max(1, filter_var($pageValue, FILTER_VALIDATE_INT) ?: 1);
		$perPage = 10;
		$model = new ClientModel($this->app->db());
		$total = $model->count($search);
		$totalPages = max(1, (int) ceil($total / $perPage));
		$page = min($page, $totalPages);

		$this->renderClientPage('clients/liste', [
			'clients' => $model->paginate($page, $perPage, $search, $sort, $direction),
			'search' => $search,
			'sort' => $sort,
			'direction' => $direction,
			'page' => $page,
			'totalPages' => $totalPages,
			'total' => $total,
			'perPage' => $perPage
		]);
	}

	public function show($id): void {
		$id = (int) $id;
		if ($this->requireAccess(self::STAFF_ROLES) === null) return;

		$model = new ClientModel($this->app->db());
		$client = $model->find($id);
		if ($client === null) {
			$this->notFound();
			return;
		}

		$this->renderClientPage('clients/detail', [
			'client' => $client,
			'reservations' => $model->reservations($id)
		]);
	}

	public function createForm(): void {
		if ($this->requireAccess(self::STAFF_ROLES) === null) return;

		$this->renderClientPage('clients/formulaire', [
			'client' => null,
			'errors' => [],
			'old' => [ 'name' => '', 'phone' => '' ]
		]);
	}

	public function store(): void {
		if ($this->requireAccess(self::STAFF_ROLES) === null) return;
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/clients/nouveau');
			return;
		}

		$this->save(null);
	}

	public function editForm($id): void {
		$id = (int) $id;
		if ($this->requireAccess(self::STAFF_ROLES) === null) return;

		$client = (new ClientModel($this->app->db()))->find($id);
		if ($client === null) {
			$this->notFound();
			return;
		}

		$this->renderClientPage('clients/formulaire', [
			'client' => $client,
			'errors' => [],
			'old' => [ 'name' => $client['name'], 'phone' => $client['phone'] ]
		]);
	}

	public function update($id): void {
		$id = (int) $id;
		if ($this->requireAccess(self::STAFF_ROLES) === null) return;
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/clients/' . $id . '/modifier');
			return;
		}

		$this->save($id);
	}

	public function delete($id): void {
		$id = (int) $id;
		$user = $this->requireAccess(self::DELETE_ROLES);
		if ($user === null) return;
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/clients');
			return;
		}

		$model = new ClientModel($this->app->db());
		if ($model->find($id) === null) {
			$this->notFound();
			return;
		}
		if ($model->hasReservations($id)) {
			$this->setFlash('danger', 'Ce client est associé à une ou plusieurs réservations et ne peut pas être supprimé.');
			$this->app->redirect('/app/clients');
			return;
		}

		try {
			$model->delete($id);
			$this->setFlash('success', 'Le client a été supprimé.');
		} catch (PDOException $exception) {
			$this->setFlash('danger', 'Impossible de supprimer ce client : il est peut-être encore associé à une réservation.');
		}
		$this->app->redirect('/app/clients');
	}

	public function forceDelete($id): void {
		$id = (int) $id;
		$user = $this->requireAccess([ 'Administrateur' ]);
		if ($user === null) return;
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/clients');
			return;
		}
		try {
			(new ClientModel($this->app->db()))->forceDelete($id);
			$this->setFlash('success', 'Le client a été supprimé définitivement.');
		} catch (PDOException | \RuntimeException $exception) {
			$this->setFlash('danger', 'Suppression définitive impossible.');
		}
		$this->app->redirect('/app/clients');
	}

	private function save(?int $id): void {
		$model = new ClientModel($this->app->db());
		$old = [
			'name' => trim($this->postValue('name')),
			'phone' => trim($this->postValue('phone'))
		];
		$errors = [];

		if ($old['name'] === '' || mb_strlen($old['name']) > 255) {
			$errors['name'] = 'Le nom du client est requis (255 caractères maximum).';
		}
		if ($old['phone'] === '' || mb_strlen($old['phone']) > 20) {
			$errors['phone'] = 'Le téléphone est requis (20 caractères maximum).';
		}

		if ($errors !== []) {
			$client = $id === null ? null : $model->find($id);
			if ($id !== null && $client === null) {
				$this->notFound();
				return;
			}
			$this->renderClientPage('clients/formulaire', [
				'client' => $client,
				'errors' => $errors,
				'old' => $old
			]);
			return;
		}

		try {
			if ($id === null) {
				$id = $model->create($old);
				$this->setFlash('success', 'Le client a été créé.');
			} else {
				$model->update($id, $old);
				$this->setFlash('success', 'Les informations du client ont été modifiées.');
			}
		} catch (PDOException $exception) {
			$client = $id === null ? null : $model->find($id);
			$this->renderClientPage('clients/formulaire', [
				'client' => $client,
				'errors' => [ 'form' => 'Une erreur est survenue pendant l’enregistrement du client.' ],
				'old' => $old
			]);
			return;
		}

		$this->app->redirect('/app/clients');
	}

	private function requireAccess(array $allowedRoles): ?array {
		$user = $_SESSION['hotel_user'] ?? null;
		if (!is_array($user)) {
			$this->app->redirect('/connexion');
			return null;
		}
		if (!in_array($user['role'] ?? '', $allowedRoles, true)) {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return null;
		}

		return $user;
	}

	private function renderClientPage(string $view, array $data): void {
		$user = $_SESSION['hotel_user'];
		$this->renderPage('clients', true, $view, [
			'clients' => self::STAFF_ROLES
		], $data + [
			'authUser' => $user,
			'csrfToken' => $this->csrfToken()
		]);
	}

	private function notFound(): void {
		$this->app->response()->status(404);
		$this->renderClientPage('erreurs/introuvable', []);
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

	private function setFlash(string $type, string $message): void {
		$_SESSION['hotel_flash'] = [ 'type' => $type, 'message' => $message ];
	}
}
