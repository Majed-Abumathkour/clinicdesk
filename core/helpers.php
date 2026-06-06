<?php

if (!function_exists('redirect')) {
    function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}

if (!function_exists('appUrl')) {
    function appUrl(string $page, string $action = 'index', array $query = []): string
    {
        $params = array_merge(['page' => $page, 'action' => $action], $query);
        return BASE_URL . '/index.php?' . http_build_query($params);
    }
}

if (!function_exists('sanitize')) {
    function sanitize(?string $value): string
    {
        return trim((string) $value);
    }
}

if (!function_exists('containsHtmlTags')) {
    function containsHtmlTags(?string $value): bool
    {
        return preg_match('/<[^>]*>/', (string) $value) === 1;
    }
}

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('displayName')) {
    function displayName(mixed $value): string
    {
        $name = trim((string) $value);
        if ($name === '') {
            return '-';
        }

        return containsHtmlTags($name) ? 'Invalid name' : $name;
    }
}

if (!function_exists('formatDate')) {
    function formatDate(?string $date): string
    {
        if (!$date) {
            return '-';
        }

        $dt = date_create($date);
        return $dt ? $dt->format('Y-m-d') : '-';
    }
}

if (!function_exists('formatTime')) {
    function formatTime(?string $time): string
    {
        if (!$time) {
            return '-';
        }

        $dt = date_create($time);
        return $dt ? $dt->format('H:i') : '-';
    }
}

if (!function_exists('setFlash')) {
    function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'][] = [
            'type' => $type,
            'message' => $message,
        ];
    }
}

if (!function_exists('getFlash')) {
    function getFlash(): array
    {
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flash;
    }
}

if (!function_exists('currentPage')) {
    function currentPage(): string
    {
        return $_GET['page'] ?? 'dashboard';
    }
}

if (!function_exists('currentAction')) {
    function currentAction(): string
    {
        return $_GET['action'] ?? 'index';
    }
}

if (!function_exists('methodIsPost')) {
    function methodIsPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }
}

if (!function_exists('abort403')) {
    function abort403(): void
    {
        http_response_code(403);
        require __DIR__ . '/../views/errors/403.php';
        exit;
    }
}



