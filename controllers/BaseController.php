<?php

namespace controllers;

use core\CSRF;

abstract class BaseController
{
    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../views/' . $view . '.php';
    }

    protected function redirectTo(string $page, string $action = 'index', array $query = []): void
    {
        redirect(appUrl($page, $action, $query));
    }

    protected function validateCsrfOrRedirect(string $fallbackPage, string $fallbackAction = 'index', array $query = []): bool
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!CSRF::validateToken((string) $token)) {
            setFlash('danger', 'Invalid request token. Please try again.');
            $this->redirectTo($fallbackPage, $fallbackAction, $query);
            return false;
        }

        return true;
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }
}

