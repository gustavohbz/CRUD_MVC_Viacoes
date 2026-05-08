<?php

declare(strict_types=1);

/** Front controller do app. Recebe o request e envia para o Router. */
$uri = (string)($_SERVER['REQUEST_URI'] ?? '/');
$path = parse_url($uri, PHP_URL_PATH);
$path = is_string($path) ? $path : '/';

if (!str_starts_with($path, '/api')) {
	session_start();
    // SIMULAÇÃO: Força o login como Admin (ID 1 do seu banco)
    // Isso é temporário até você criar o Controller de Login.
    if (!isset($_SESSION['usuario_id'])) {
        $_SESSION['usuario_id'] = 1;
        $_SESSION['usuario_nivel'] = 'admin';
    }
}

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../database/db.php';

use App\Core\Router;

$router = new Router();

require __DIR__ . '/../routes/web.php';
require __DIR__ . '/../routes/api.php';
//aqui criei uma copia de rotas para conseguir acessar as outras infos,sem rota ia dar erro 404
require __DIR__ . '/../routes/routes_viacoes/web_viacoes.php';
require __DIR__ . '/../routes/routes_viacoes/api_viacoes.php';


$method = (string)($_SERVER['REQUEST_METHOD'] ?? 'GET');

$router->dispatch($method, $uri);
