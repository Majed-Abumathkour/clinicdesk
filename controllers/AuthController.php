<?php

namespace controllers;

use core\Auth;
use models\UserModel;

class AuthController extends BaseController
{
    public function loginAction(): void
    {
        if (Auth::check()) {
            $this->redirectTo('dashboard', 'index');
        }

        if ($this->isPost()) {
            if (!$this->validateCsrfOrRedirect('auth', 'login')) {
                return;
            }

            $email = filter_var(sanitize($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
            $password = (string) ($_POST['password'] ?? '');

            $userModel = new UserModel();
            $user = $userModel->findByEmail((string) $email);

            if (!$user || !password_verify($password, (string) $user['password'])) {
                setFlash('danger', 'Invalid credentials.');
                $this->redirectTo('auth', 'login');
            }

            if ((int) $user['is_active'] !== 1) {
                setFlash('danger', 'Account suspended. Contact admin.');
                $this->redirectTo('auth', 'login');
            }

            Auth::login($user);
            $this->redirectTo('dashboard', 'index');
        }

        $this->render('auth/login', [
            'pageTitle' => 'Login',
            'bodyClass' => 'hold-transition login-page',
        ]);
    }

    public function logoutAction(): void
    {
        if (!$this->isPost()) {
            $this->redirectTo('auth', 'login');
        }

        if (!$this->validateCsrfOrRedirect('dashboard', 'index')) {
            return;
        }

        Auth::logout();
    }
}

