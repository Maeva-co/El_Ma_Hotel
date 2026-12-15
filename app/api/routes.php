<?php
require_once __DIR__  . '/v1/OrderControllerV1.php';

Flight::group('/api/v1', function () {
    Flight::route('GET /commandes',      [OrderControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id',  [OrderControllerV1::class, 'lire']);
});