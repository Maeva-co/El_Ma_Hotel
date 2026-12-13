<?php

use app\controllers\ApiExampleController;
use app\controllers\FrontendController;
use app\controllers\HomeController;
use app\controllers\RoomController;
use app\controllers\ReservationController;
use app\controllers\ClientController;
use app\controllers\ProductController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\AuthController;
use app\controllers\OrderController;
use app\controllers\StockController;
use app\controllers\DashboardController;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app) {

	$router->get('/', [HomeController::class, 'index']);
	$router->get('/app', [FrontendController::class, 'dashboard']);
	$router->get('/chambres', [RoomController::class, 'catalogue']);
	$router->get('/chambres/@id:[0-9]+', [RoomController::class, 'show']);
	$router->get('/connexion', [AuthController::class, 'loginPage']);
	$router->get('/inscription', [AuthController::class, 'registerPage']);
	$router->post('/connexion', [AuthController::class, 'login']);
	$router->post('/connexion-demo', [AuthController::class, 'demoLogin']);
	$router->post('/inscription', [AuthController::class, 'register']);
	$router->post('/deconnexion', [AuthController::class, 'logout']);
	$router->post('/mot-de-passe-oublie', [FrontendController::class, 'forgotPassword']);
	$router->post('/nouveau-mot-de-passe', [FrontendController::class, 'resetPassword']);

	$publicPages = [
		'/mot-de-passe-oublie' => ['mot-de-passe-oublie', 'authentification/mot-de-passe-oublie'],
		'/nouveau-mot-de-passe' => ['nouveau-mot-de-passe', 'authentification/nouveau-mot-de-passe'],
		'/verification-email' => ['verification-email', 'authentification/verification-email']
	];
	foreach ($publicPages as $path => $route) {
		$router->get($path, function () use ($app, $route) {
			(new FrontendController($app))->publicPage($route[0], $route[1]);
		});
	}

	$applicationPages = [
		'/app/types-de-chambre' => ['types-de-chambre', ['Gestionnaire'], 'types-de-chambre/index'],
		'/app/etages' => ['etages', ['Gestionnaire'], 'etages/index'],
		'/app/statuts' => ['statuts', ['Gestionnaire'], 'statuts/index'],
		'/app/mobilier' => ['mobilier', ['Gestionnaire'], 'mobilier/index'],
		'/app/utilisateurs' => ['utilisateurs', ['Administrateur'], 'utilisateurs/liste'],
		'/app/roles-et-droits' => ['roles-et-droits', ['Administrateur'], 'roles-et-droits/index'],
		'/app/mon-profil' => ['mon-profil', ['Utilisateur', 'Gestionnaire', 'Administrateur'], 'profil/index']
	];
	$routeAccess = [];
	foreach ($applicationPages as $route) {
		$routeAccess[$route[0]] = $route[1];
	}
	$routeAccess['clients'] = ['Utilisateur', 'Gestionnaire', 'Administrateur'];
	$routeAccess['produits'] = ['Utilisateur', 'Gestionnaire', 'Administrateur'];
	foreach ($applicationPages as $path => $route) {
		$router->get($path, function () use ($app, $route, $routeAccess) {
			(new FrontendController($app))->application($route[0], $route[2], $routeAccess);
		});
	}
	$router->post('/app/mon-profil', [FrontendController::class, 'updateProfile']);
	$router->post('/app/mon-profil/mot-de-passe', [FrontendController::class, 'changePassword']);
	$router->get('/hello-world/@name', function ($name) {
		echo '<h1>Hello world! Oh hey ' . $name . '!</h1>';
	});

	// $router->group('/api', function () use ($router) {
	// 	$router->get('/users', [ApiExampleController::class, 'getUsers']);
	// 	$router->get('/users/@id:[0-9]', [ApiExampleController::class, 'getUser']);
	// 	$router->post('/users/@id:[0-9]', [ApiExampleController::class, 'updateUser']);
	// });

	$router->get('/phpinfo', function () {
		phpinfo();
	});
	$router->get('/@page', [FrontendController::class, 'publicPage']);

	$router->group('/app/reservations', function (Router $router) use ($app) {
		$router->get('', [ReservationController::class, 'index']);
		$router->get('/nouvelle', [ReservationController::class, 'createForm']);
		$router->post('/nouvelle', [ReservationController::class, 'store']);
		$router->get('/@id:[0-9]+/modifier', [ReservationController::class, 'editForm']);
		$router->post('/@id:[0-9]+/modifier', [ReservationController::class, 'update']);
		$router->post('/@id:[0-9]+/supprimer', [ReservationController::class, 'delete']);
		$router->post('/@id:[0-9]+/supprimer-definitivement', [ReservationController::class, 'forceDelete']);
	});

	$router->group('/app/clients', function (Router $router) {
		$router->get('', [ClientController::class, 'index']);
		$router->get('/nouveau', [ClientController::class, 'createForm']);
		$router->post('/nouveau', [ClientController::class, 'store']);
		$router->get('/@id:[0-9]+', [ClientController::class, 'show']);
		$router->get('/@id:[0-9]+/modifier', [ClientController::class, 'editForm']);
		$router->post('/@id:[0-9]+/modifier', [ClientController::class, 'update']);
		$router->post('/@id:[0-9]+/supprimer', [ClientController::class, 'delete']);
		$router->post('/@id:[0-9]+/supprimer-definitivement', [ClientController::class, 'forceDelete']);
	});

	$router->group('/app/produits', function(Router $router) {
		$router->get('', [ ProductController::class, 'index' ]);
		$router->get('/nouveau', [ ProductController::class, 'createForm' ]);
		$router->post('/nouveau', [ ProductController::class, 'store' ]);
		$router->get('/@id:[0-9]+', [ ProductController::class, 'show' ]);
		$router->get('/@id:[0-9]+/modifier', [ ProductController::class, 'editForm' ]);
		$router->post('/@id:[0-9]+/modifier', [ ProductController::class, 'update' ]);
		$router->post('/@id:[0-9]+/supprimer', [ ProductController::class, 'delete' ]);
		$router->post('/@id:[0-9]+/supprimer-definitivement', [ ProductController::class, 'forceDelete' ]);
	});

	$router->group('/app/stocks', function(Router $router) {
		$router->get('', [ StockController::class, 'index' ]);
		$router->get('/nouveau', [ StockController::class, 'createForm' ]);
		$router->post('/nouveau', [ StockController::class, 'store' ]);
	});

	$router->get('/app/nouvelle-reservation', function () use ($app) {
		$app->redirect('/app/reservations/nouvelle');
	});

	$router->group('/app/commandes', function (Router $router) {
		$router->get('', [OrderController::class, 'index']);
		$router->get('/nouvelle', [OrderController::class, 'createForm']);
		$router->post('/nouvelle', [OrderController::class, 'store']);
		$router->get('/@id:[0-9]+', [OrderController::class, 'show']);
		$router->get('/@id:[0-9]+/modifier', [OrderController::class, 'editForm']);
		$router->post('/@id:[0-9]+/modifier', [OrderController::class, 'update']);
		$router->post('/@id:[0-9]+/modifier-statut', [OrderController::class, 'updateStatus']);
		$router->post('/@id:[0-9]+/supprimer', [OrderController::class, 'delete']);
		$router->post('/@id:[0-9]+/supprimer-definitivement', [OrderController::class, 'forceDelete']);
	});
	$router->get('/app/tableau-de-bord', [DashboardController::class, 'index']);
}, [SecurityHeadersMiddleware::class]);
