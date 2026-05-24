<?php

declare(strict_types=1);

namespace App\Support;

class Response
{
    public static function view(string $view, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: text/html; charset=UTF-8');

        extract($data, EXTR_SKIP);

        $viewPath = dirname(__DIR__, 2) . '/views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            self::notFound('View not found');
        }

        require $viewPath;
        exit;
    }

    public static function json(int $status, array $data): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');

        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    public static function redirect(string $url, int $status = 302): void
    {
        http_response_code($status);
        header('Location: ' . $url);
        exit;
    }

    public static function text(int $status, string $message): void
    {
        http_response_code($status);
        header('Content-Type: text/plain; charset=UTF-8');

        echo $message;
        exit;
    }

    public static function notFound(string $message = '404 Not Found'): void
    {
        http_response_code(404);
        header('Content-Type: text/html; charset=UTF-8');

        echo '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>404 Not Found</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f8fafc;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .error-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 34px 40px;
            text-align: center;
            width: 360px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .error-card h1 {
            margin: 0 0 16px;
            font-size: 32px;
        }

        .error-card p {
            color: #475569;
            line-height: 1.6;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <h1>404 Not Found</h1>
        <p>The requested URL was not found on this server.</p>
    </div>
</body>
</html>
        ';

        exit;
    }

    public static function methodNotAllowed(array $allowedMethods = []): void
    {
        if (!empty($allowedMethods)) {
            header('Allow: ' . implode(', ', $allowedMethods));
        }

        self::text(405, '405 Method Not Allowed');
    }
}