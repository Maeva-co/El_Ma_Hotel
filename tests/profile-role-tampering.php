<?php

require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/app/controllers/BaseController.php';
require dirname(__DIR__) . '/app/controllers/FrontendController.php';

use app\controllers\FrontendController;

$app = \Flight::app();
$app->set('flight.views.path', dirname(__DIR__) . '/app/views');
$app->set('flight.views.extension', '.php');
$app->set('csp_nonce', 'profile-role-test');

$db = new PDO('sqlite::memory:');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('CREATE TABLE user (id INTEGER PRIMARY KEY, username TEXT NOT NULL, email TEXT NOT NULL, password TEXT NOT NULL, role_id INTEGER NOT NULL)');
$db->exec("INSERT INTO user (id, username, email, password, role_id) VALUES (1, 'Mina', 'mina@example.test', 'unused-hash', 1)");
$app->set('db', $db);

$_SESSION = [
	'hotel_user' => [
		'id' => 1,
		'username' => 'Mina',
		'email' => 'mina@example.test',
		'role' => 'Utilisateur'
	],
	'hotel_csrf' => 'valid-test-token'
];
$_POST = [
	'csrf_token' => 'valid-test-token',
	'username' => 'Mina modifiée',
	'email' => 'nouvelle@example.test',
	'role' => 'Administrateur'
];

ob_start();
(new FrontendController($app))->updateProfile();
$html = ob_get_clean();
$savedUser = $db->query('SELECT username, email, role_id FROM user WHERE id = 1')->fetch(PDO::FETCH_ASSOC);

if ($savedUser !== [ 'username' => 'Mina', 'email' => 'mina@example.test', 'role_id' => 1 ]) {
	fwrite(STDERR, "Échec : la requête altérée a modifié le compte.\n");
	exit(1);
}
if (strpos($html, 'Le rôle ne peut pas être modifié depuis le profil.') === false) {
	fwrite(STDERR, "Échec : la requête altérée n’a pas été rejetée explicitement.\n");
	exit(1);
}

echo "OK : le champ rôle est rejeté et le compte reste inchangé.\n";
