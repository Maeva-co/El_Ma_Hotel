<?php

namespace app\controllers;

class AuthController extends FrontendController
{
    public function loginPage(): void
    {
        $this->app->render('layouts/public', [
            'page' => 'connexion',
            'view' => 'authentification/connexion',
            'viewPath' => dirname(__DIR__) . '/views/pages/authentification/connexion.php',
            'nonce' => $this->app->get('csp_nonce'),
            'csrfToken' => $this->csrfToken(),
            'currentUser' => $_SESSION['hotel_user'] ?? null,
            'flashMessage' => $_SESSION['hotel_flash'] ?? null,
            'email' => ''
        ]);
        unset($_SESSION['hotel_flash']);
    }

    public function registerPage(): void
    {
        $this->app->render('layouts/public', [
            'page' => 'inscription',
            'view' => 'authentification/inscription',
            'viewPath' => dirname(__DIR__) . '/views/pages/authentification/inscription.php',
            'nonce' => $this->app->get('csp_nonce'),
            'csrfToken' => $this->csrfToken(),
            'currentUser' => $_SESSION['hotel_user'] ?? null,
            'flashMessage' => $_SESSION['hotel_flash'] ?? null,
            'username' => '',
            'email' => ''
        ]);
        unset($_SESSION['hotel_flash']);
    }
}
