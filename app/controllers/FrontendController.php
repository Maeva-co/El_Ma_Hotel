<?php

namespace app\controllers;

class FrontendController extends BaseController {

	public function publicPage($page, $view = 'erreurs/introuvable') {
		$this->renderPublicPage($page, $view);
	}

	public function login() {
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/connexion');
			return;
		}

		$email = strtolower(trim($this->postValue('email')));
		$password = $this->postValue('password');
		$statement = $this->app->db()->prepare(
			'SELECT user.id, user.username, user.email, user.password, role.label AS role
			FROM user
			INNER JOIN role ON role.id = user.role_id
			WHERE LOWER(user.email) = ?
			LIMIT 1'
		);
		$statement->execute([ $email ]);
		$user = $statement->fetch(\PDO::FETCH_ASSOC);

		if ($user === false || !password_verify($password, $user['password'])) {
			$this->app->render('layouts/public', [
				'page' => 'connexion',
				'view' => 'authentification/connexion',
				'viewPath' => dirname(__DIR__) . '/views/pages/authentification/connexion.php',
				'nonce' => $this->app->get('csp_nonce'),
				'csrfToken' => $this->csrfToken(),
				'currentUser' => $_SESSION['hotel_user'] ?? null,
				'flashMessage' => [
					'type' => 'danger',
					'message' => 'Adresse e-mail ou mot de passe invalide.'
				],
				'email' => $email
			]);
			return;
		}

		$this->establishSession($user);
		$this->redirectForRole($user['role']);
	}

	public function demoLogin() {
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/connexion');
			return;
		}

		$role = $this->postValue('role');
		$demoRoles = [ 'Utilisateur', 'Gestionnaire', 'Administrateur' ];
		if (!in_array($role, $demoRoles, true)) {
			$this->setFlash('danger', 'Ce rôle de démonstration n’est pas valide.');
			$this->app->redirect('/connexion');
			return;
		}

		$statement = $this->app->db()->prepare(
			'SELECT user.id, user.username, user.email, role.label AS role
			FROM user
			INNER JOIN role ON role.id = user.role_id
			WHERE role.label = ?
			ORDER BY user.id
			LIMIT 1'
		);
		$statement->execute([ $role ]);
		$user = $statement->fetch(\PDO::FETCH_ASSOC);

		if ($user === false) {
			$this->setFlash('danger', 'Aucun compte de démonstration n’est disponible pour ce rôle.');
			$this->app->redirect('/connexion');
			return;
		}

		$this->establishSession($user);
		$this->redirectForRole($user['role']);
	}

	public function register() {
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/inscription');
			return;
		}

		$username = trim($this->postValue('username'));
		$email = strtolower(trim($this->postValue('email')));
		$password = $this->postValue('password');
		$passwordConfirm = $this->postValue('password_confirm');

		if ($username === '' || strlen($username) > 255 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
			$error = 'Vérifiez votre nom d’utilisateur et votre adresse e-mail.';
		} elseif (strlen($password) < 8) {
			$error = 'Le mot de passe doit contenir au moins 8 caractères.';
		} elseif ($password !== $passwordConfirm) {
			$error = 'Les mots de passe ne correspondent pas.';
		} else {
			$error = null;
		}

		if ($error !== null) {
			$this->app->render('layouts/public', [
				'page' => 'inscription',
				'view' => 'authentification/inscription',
				'viewPath' => dirname(__DIR__) . '/views/pages/authentification/inscription.php',
				'nonce' => $this->app->get('csp_nonce'),
				'csrfToken' => $this->csrfToken(),
				'currentUser' => $_SESSION['hotel_user'] ?? null,
				'flashMessage' => [ 'type' => 'danger', 'message' => $error ],
				'username' => $username,
				'email' => $email
			]);
			return;
		}

		$duplicate = $this->app->db()->prepare(
			'SELECT id FROM user
			WHERE LOWER(username) = LOWER(?) OR LOWER(email) = LOWER(?)
			LIMIT 1'
		);
		$duplicate->execute([ $username, $email ]);
		if ($duplicate->fetch(\PDO::FETCH_ASSOC) !== false) {
			$this->app->render('layouts/public', [
				'page' => 'inscription',
				'view' => 'authentification/inscription',
				'viewPath' => dirname(__DIR__) . '/views/pages/authentification/inscription.php',
				'nonce' => $this->app->get('csp_nonce'),
				'csrfToken' => $this->csrfToken(),
				'currentUser' => $_SESSION['hotel_user'] ?? null,
				'flashMessage' => [ 'type' => 'danger', 'message' => 'Ce nom d’utilisateur ou cette adresse e-mail est déjà utilisé.' ],
				'username' => $username,
				'email' => $email
			]);
			return;
		}

		$roleStatement = $this->app->db()->prepare('SELECT id FROM role WHERE label = ? LIMIT 1');
		$roleStatement->execute([ 'Visiteur' ]);
		$visitorRoleId = $roleStatement->fetchColumn();
		if ($visitorRoleId === false) {
			throw new \RuntimeException('Le rôle Visiteur est absent. Exécutez les scripts SQL de la base.');
		}

		$insert = $this->app->db()->prepare(
			'INSERT INTO user (role_id, username, email, password) VALUES (?, ?, ?, ?)'
		);
		$insert->execute([
			$visitorRoleId,
			$username,
			$email,
			password_hash($password, PASSWORD_DEFAULT)
		]);

		$this->establishSession([
			'id' => $this->app->db()->lastInsertId(),
			'username' => $username,
			'email' => $email,
			'role' => 'Visiteur'
		]);
		$this->setFlash('success', 'Votre compte Visiteur a été créé.');
		$this->app->redirect('/');
	}

	public function logout() {
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/');
			return;
		}

		$_SESSION = [];
		$cookie = session_get_cookie_params();
		setcookie(session_name(), '', time() - 42000, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
		session_destroy();
		$this->app->redirect('/');
	}

	public function forgotPassword() {
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
		} else {
			$this->setFlash('info', 'L’envoi de courriels n’est pas configuré : aucun lien de réinitialisation n’a été envoyé.');
		}
		$this->app->redirect('/mot-de-passe-oublie');
	}

	public function resetPassword() {
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
		} else {
			$this->setFlash('danger', 'Aucun lien de réinitialisation valide n’a été fourni.');
		}
		$this->app->redirect('/nouveau-mot-de-passe');
	}

	public function updateProfile(): void {
		$user = $_SESSION['hotel_user'] ?? null;
		if (!is_array($user) || !in_array($user['role'] ?? '', [ 'Utilisateur', 'Gestionnaire', 'Administrateur' ], true)) {
			$this->app->redirect('/connexion');
			return;
		}
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/mon-profil');
			return;
		}
		if ($this->hasRoleInput()) {
			$this->renderProfileForm($user, [
				'username' => $user['username'],
				'email' => $user['email']
			], [ 'form' => 'Le rôle ne peut pas être modifié depuis le profil.' ]);
			return;
		}

		$old = [
			'username' => trim($this->postValue('username')),
			'email' => strtolower(trim($this->postValue('email')))
		];
		$errors = [];
		if ($old['username'] === '' || mb_strlen($old['username']) > 255) {
			$errors['username'] = 'Le nom est obligatoire (255 caractères maximum).';
		}
		if (filter_var($old['email'], FILTER_VALIDATE_EMAIL) === false || strlen($old['email']) > 255) {
			$errors['email'] = 'Saisissez une adresse e-mail valide (255 caractères maximum).';
		}

		$userId = filter_var($user['id'] ?? null, FILTER_VALIDATE_INT);
		if ($userId === false || $userId < 1) {
			$this->app->response()->status(401);
			$this->app->redirect('/connexion');
			return;
		}
		if ($errors === []) {
			$duplicate = $this->app->db()->prepare(
				'SELECT id FROM user WHERE id <> ? AND (LOWER(username) = LOWER(?) OR LOWER(email) = LOWER(?)) LIMIT 1'
			);
			$duplicate->execute([ $userId, $old['username'], $old['email'] ]);
			if ($duplicate->fetchColumn() !== false) {
				$errors['form'] = 'Ce nom ou cette adresse e-mail est déjà utilisé.';
			}
		}

		if ($errors !== []) {
			$this->renderProfileForm($user, $old, $errors);
			return;
		}

		try {
			$update = $this->app->db()->prepare('UPDATE user SET username = ?, email = ? WHERE id = ?');
			$update->execute([ $old['username'], $old['email'], $userId ]);
		} catch (\PDOException $exception) {
			$this->renderProfileForm($user, $old, [ 'form' => 'Une erreur est survenue pendant la mise à jour du profil.' ]);
			return;
		}

		$_SESSION['hotel_user']['username'] = $old['username'];
		$_SESSION['hotel_user']['email'] = $old['email'];
		$this->setFlash('success', 'Votre profil a été mis à jour.');
		$this->app->redirect('/app/mon-profil');
	}

	private function renderProfileForm(array $user, array $old, array $errors): void {
		$this->renderPage('mon-profil', true, 'profil/index', [
			'mon-profil' => [ 'Utilisateur', 'Gestionnaire', 'Administrateur' ]
		], [
			'authUser' => $user,
			'csrfToken' => $this->csrfToken(),
			'old' => $old,
			'errors' => $errors
		]);
	}

	public function changePassword(): void {
		$user = $_SESSION['hotel_user'] ?? null;
		if (!is_array($user) || !in_array($user['role'] ?? '', [ 'Utilisateur', 'Gestionnaire', 'Administrateur' ], true)) {
			$this->app->redirect('/connexion');
			return;
		}
		if (!$this->hasValidCsrfToken()) {
			$this->setFlash('danger', 'Votre session a expiré. Réessayez.');
			$this->app->redirect('/app/mon-profil');
			return;
		}
		if ($this->hasRoleInput()) {
			$this->renderProfileForm($user, [
				'username' => $user['username'],
				'email' => $user['email']
			], [ 'form' => 'Le rôle ne peut pas être modifié depuis le profil.' ]);
			return;
		}

		$userId = filter_var($user['id'] ?? null, FILTER_VALIDATE_INT);
		$currentPassword = $this->postValue('current_password');
		$newPassword = $this->postValue('new_password');
		$passwordConfirm = $this->postValue('password_confirm');
		$errors = [];
		if ($userId === false || $userId < 1) {
			$this->app->response()->status(401);
			$this->app->redirect('/connexion');
			return;
		}

		$statement = $this->app->db()->prepare('SELECT password FROM user WHERE id = ? LIMIT 1');
		$statement->execute([ $userId ]);
		$passwordHash = $statement->fetchColumn();
		if ($passwordHash === false || !password_verify($currentPassword, (string) $passwordHash)) {
			$errors['current_password'] = 'Le mot de passe actuel est incorrect.';
		}
		if (strlen($newPassword) < 8) {
			$errors['new_password'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
		}
		if ($newPassword !== $passwordConfirm) {
			$errors['password_confirm'] = 'Les mots de passe ne correspondent pas.';
		}

		if ($errors !== []) {
			$this->renderProfileForm($user, [
				'username' => $user['username'],
				'email' => $user['email']
			], $errors);
			return;
		}

		try {
			$update = $this->app->db()->prepare('UPDATE user SET password = ? WHERE id = ?');
			$update->execute([ password_hash($newPassword, PASSWORD_DEFAULT), $userId ]);
		} catch (\PDOException $exception) {
			$this->renderProfileForm($user, [
				'username' => $user['username'],
				'email' => $user['email']
			], [ 'password_form' => 'Une erreur est survenue pendant le changement de mot de passe.' ]);
			return;
		}

		$this->setFlash('success', 'Votre mot de passe a été modifié.');
		$this->app->redirect('/app/mon-profil');
	}

	public function dashboard() {
		$this->app->redirect('/app/tableau-de-bord');
	}

	public function application($page, $view, array $routeAccess) {
		$user = $_SESSION['hotel_user'] ?? null;
		if (!is_array($user)) {
			$this->app->redirect('/connexion');
			return;
		}
		if (!in_array($user['role'] ?? '', $routeAccess[$page] ?? [], true)) {
			$this->app->response()->status(403);
			$this->renderPublicPage('acces-refuse', 'erreurs/acces-refuse');
			return;
		}

		$this->renderPage($page, true, $view, $routeAccess, [
			'authUser' => $user,
			'csrfToken' => $this->csrfToken()
		]);
	}

	private function hasValidCsrfToken() {
		$submitted = $this->postValue('csrf_token');
		return isset($_SESSION['hotel_csrf'])
			&& $submitted !== ''
			&& hash_equals($_SESSION['hotel_csrf'], $submitted);
	}

	private function hasRoleInput(): bool {
		return array_key_exists('role', $_POST) || array_key_exists('role_id', $_POST);
	}

	private function postValue($key) {
		return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
	}

	private function establishSession(array $user) {
		session_regenerate_id(true);
		$_SESSION['hotel_csrf'] = bin2hex(random_bytes(32));
		$_SESSION['hotel_user'] = [
			'id' => (int) $user['id'],
			'username' => $user['username'],
			'email' => $user['email'],
			'role' => $user['role']
		];
	}

	private function setFlash($type, $message) {
		$_SESSION['hotel_flash'] = [
			'type' => $type,
			'message' => $message
		];
	}

	private function redirectForRole($role) {
		$this->app->redirect($role === 'Visiteur' ? '/' : '/app/tableau-de-bord');
	}

}
