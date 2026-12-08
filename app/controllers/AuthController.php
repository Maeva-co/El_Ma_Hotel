<?php

namespace app\controllers;

use flight\Engine;
use app\models\UserModel;

class AuthController
{
    protected Engine $app;
    public function __construct(Engine $app)
    {
        $this->app = $app;
    }
    public function loginPage(): void
    {
        $this->app->render('auth/login');
    }
    public function login(): void
    {
        $data = $this->app->request()->data;
        $email = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');

        if ($email === '' || $password === '') {
            $this->app->render('auth/login', [
                'error' => 'Veuillez remplir tous les champs.',
            ]);
            return;
        }

        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);

        if (!$user || !$userModel->verifyPassword($password, $user['password'])) {
            $this->app->render('auth/login', [
                'error' => 'E-mail ou mot de passe incorrect.',
            ]);
            return;
        }

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role_id' => (int) $user['role_id'],
            'role' => $user['role'],
        ];

        $this->app->redirect('/dashboard');
    }
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->app->redirect('/login');
    }

    public function registerPage(): void
    {
        $this->app->render('auth/register');
    }
    public function register(): void
    {
        $data = $this->app->request()->data;
        $username = trim((string) ($data['username'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        $confirmPassword = (string) ($data['confirm_password'] ?? '');

        if ($username === '' || $email === '' || $password === '' || $confirmPassword === '') {
            $this->app->render('auth/register', [
                'error' => 'Veuillez remplir tous les champs.',
            ]);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->app->render('auth/register', [
                'error' => 'Adresse e-mail invalide.',
            ]);
            return;
        }

        if ($password !== $confirmPassword) {
            $this->app->render('auth/register', [
                'error' => 'Les mots de passe ne correspondent pas.',
            ]);
            return;
        }

        if (strlen($password) < 6) {
            $this->app->render('auth/register', [
                'error' => 'Le mot de passe doit contenir au moins 6 caractères.',
            ]);
            return;
        }

        $userModel = new UserModel();
        try {
            // Le rôle 1 correspond à receptionist.
            $created = $userModel->createUser(
                $username,
                $email,
                $password,
                1
            );
            if (!$created) {
                throw new \RuntimeException('Creation du compte impossible.');
            }
        } catch (\PDOException $e) {
            $this->app->render('auth/register', [
                'error' => 'Cet e-mail ou ce nom d’utilisateur est déjà utilisé.',
            ]);
            return;
        }

        $this->app->redirect('/login');
    }
}
