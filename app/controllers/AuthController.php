<?php

namespace app\controllers;

class AuthController extends FrontendController
{
    public function loginPage(): void
    {
        $this->publicPage('connexion', 'authentification/connexion');
    }

    public function registerPage(): void
    {
        $this->publicPage('inscription', 'authentification/inscription');
    }
}
