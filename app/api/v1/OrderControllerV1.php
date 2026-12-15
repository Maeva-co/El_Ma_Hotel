<?php

namespace app\api\v1;
use Flight;

require_once __DIR__ . '/../../models/OrderModel.php';

class OrderControllerV1
{
    public static function lister(): void
    {
        $liste = OrderModel::lister();
        Flight::response()->header('Content-Type', 'application/json; charset=utf-8');
        Flight::json($liste);
    }

    public static function lire(int $id): void
    {
        // TODO : trouver la commande, répondre 200 avec l'objet
        //        ou 404 si elle n'existe pas (voir partie 3)
    }
}