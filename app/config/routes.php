<?php

use app\controllers\ApiExampleController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\AuthController;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app) {

	$router->get('/', function () use ($app) {
		$app->redirect('/login');
	});

	// $router->get('/hello-world/@name', function ($name) {
	// 	echo '<h1>Hello world! Oh hey ' . $name . '!</h1>';
	// });

	// $router->group('/api', function () use ($router) {
	// 	$router->get('/users', [ApiExampleController::class, 'getUsers']);
	// 	$router->get('/users/@id:[0-9]', [ApiExampleController::class, 'getUser']);
	// 	$router->post('/users/@id:[0-9]', [ApiExampleController::class, 'updateUser']);
	// });

	// $router->get('/phpinfo', function () {
	// 	phpinfo();
	// });

	// Authentification
	$router->get('/login', [AuthController::class, 'loginPage']);
	$router->post('/login', [AuthController::class, 'login']);
	$router->post('/logout', [AuthController::class, 'logout']);
	$router->get('/register', [AuthController::class, 'registerPage']);
	$router->post('/register', [AuthController::class, 'register']);
}, [SecurityHeadersMiddleware::class]);
