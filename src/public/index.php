<?php

declare(strict_types=1);

/** Front controller do app. Recebe o request e envia para o Router. */
$uri = (string)($_SERVER['REQUEST_URI'] ?? '/');
$path = parse_url($uri, PHP_URL_PATH);
$path = is_string($path) ? $path : '/';

// 1. Inicia a sessão corretamente sem forçar dados fakes
if (!str_starts_with($path, '/api')) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../database/db.php';

use App\Core\Router;

$router = new Router();

require __DIR__ . '/../routes/web.php';
require __DIR__ . '/../routes/api.php';
require __DIR__ . '/../routes/routes_viacoes/web_viacoes.php';
require __DIR__ . '/../routes/routes_viacoes/api_viacoes.php';

$method = (string)($_SERVER['REQUEST_METHOD'] ?? 'GET');

$router->dispatch($method, $uri);