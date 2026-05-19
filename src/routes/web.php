<?php

declare(strict_types=1);

use App\Controllers\TaskController;
use App\Controllers\ViacaoController;
use App\Controllers\UsuariosController;

/** @var App\Core\Router $router */
/** @var PDO $pdo */ // Garante que o VS Code entenda que o PDO vem de fora

// --- ROTAS DE TAREFAS (Exemplo anterior) ---
$router->get('/', [TaskController::class, 'index']);
$router->get('/tasks', [TaskController::class, 'index']);
$router->get('/tasks/create', [TaskController::class, 'create']);
$router->post('/tasks', [TaskController::class, 'store']);
$router->get('/tasks/{id}/edit', [TaskController::class, 'edit']);
$router->post('/tasks/{id}', [TaskController::class, 'update']);
$router->post('/tasks/{id}/delete', [TaskController::class, 'destroy']);

// --- ROTAS DE VIAÇÕES ---
$router->get('/viacoes', [ViacaoController::class, 'index']);
$router->get('/viacoes/historico', [ViacaoController::class, 'historico']);
$router->get('/viacoes/create', [ViacaoController::class, 'create']);
$router->post('/viacoes', [ViacaoController::class, 'store']);
$router->get('/viacoes/{id}/edit', [ViacaoController::class, 'edit']);
$router->post('/viacoes/{id}', [ViacaoController::class, 'update']);
$router->post('/viacoes/{id}/delete', [ViacaoController::class, 'destroy']);

// --- ROTAS DE LOGS E USUÁRIOS ---
$router->get('/logs', [\App\Controllers\RegistroAtividadeController::class, 'index']);

// Autenticação e Nível de Acesso
$router->post('/login-do-botao', [UsuariosController::class, 'login']);
$router->get('/rebaixar-acesso', [UsuariosController::class, 'rebaixar']);
$router->get('/virar-admin', [UsuariosController::class, 'promover']); // Usando o Controller

//features
$router->get('/viacoes/historico/exportar', [ViacaoController::class, 'exportarCsv']);