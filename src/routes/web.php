<?php

declare(strict_types=1);

use App\Controllers\ViacaoController;
use App\Controllers\UsuariosController;

/** @var App\Core\Router $router */
/** @var PDO $pdo */

// --- viações  ---
$router->get('/viacoes', [ViacaoController::class, 'index']);
$router->get('/viacoes/historico', [ViacaoController::class, 'historico']);
$router->get('/viacoes/create', [ViacaoController::class, 'create']);
$router->post('/viacoes', [ViacaoController::class, 'store']);
$router->get('/viacoes/{id}/edit', [ViacaoController::class, 'edit']);
$router->post('/viacoes/{id}', [ViacaoController::class, 'update']);
$router->post('/viacoes/{id}/delete', [ViacaoController::class, 'destroy']);

// ---logs e usuarios ---
$router->get('/logs', [\App\Controllers\RegistroAtividadeController::class, 'index']);

// --- usuários ---

$router->get('/usuarios', [UsuariosController::class, 'index']);

$router->get('/usuarios/create', [UsuariosController::class, 'create']);

$router->post('/usuarios', [UsuariosController::class, 'store']);

$router->get('/usuarios/{id}/edit', [UsuariosController::class, 'edit']);

$router->post('/usuarios/{id}', [UsuariosController::class, 'update']);

// autenticação e nível de Acesso
$router->post('/login-do-botao', [UsuariosController::class, 'login']);
$router->get('/rebaixar-acesso', [UsuariosController::class, 'rebaixar']);
$router->get('/virar-admin', [UsuariosController::class, 'promover']); // Usando o Controller

//ferramentas
$router->get('/viacoes/historico/exportar', [ViacaoController::class, 'exportarCsv']);
