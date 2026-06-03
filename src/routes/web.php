<?php

declare(strict_types=1);

use App\Controllers\ViacaoController;
use App\Controllers\UsuariosController;
use App\Controllers\RegistroAtividadeController;

/** @var App\Core\Router $router */

// --- viações ---
$router->get('/viacoes',                          [ViacaoController::class, 'index']);
$router->get('/viacoes/historico',                [ViacaoController::class, 'historico']);
$router->get('/viacoes/historico/exportar',       [ViacaoController::class, 'exportarCsv']);
$router->get('/viacoes/create',                   [ViacaoController::class, 'create']);
$router->post('/viacoes',                         [ViacaoController::class, 'store']);
$router->get('/viacoes/{id}',                     [ViacaoController::class, 'show']);  // adicionado rota
$router->get('/viacoes/{id}/edit',                [ViacaoController::class, 'edit']);
$router->post('/viacoes/{id}',                    [ViacaoController::class, 'update']);
$router->post('/viacoes/{id}/delete',             [ViacaoController::class, 'destroy']);
$router->post('/viacoes/{id}/restore',            [ViacaoController::class, 'restore']); // adicionado rota

// --- usuários ---
$router->get('/usuarios',                         [UsuariosController::class, 'index']);
$router->get('/usuarios/create',                  [UsuariosController::class, 'create']);
$router->post('/usuarios',                        [UsuariosController::class, 'store']);
$router->get('/usuarios/{id}',                    [UsuariosController::class, 'show']);
$router->get('/usuarios/{id}/edit',               [UsuariosController::class, 'edit']);
$router->post('/usuarios/{id}',                   [UsuariosController::class, 'update']);
$router->post('/usuarios/{id}/delete',            [UsuariosController::class, 'destroy']);
$router->post('/usuarios/{id}/restore',           [UsuariosController::class, 'restore']);  // adicionado rota

// --- logs ---
$router->get('/logs',                             [RegistroAtividadeController::class, 'index']);

// --- autenticação ---
$router->post('/login-do-botao',                  [UsuariosController::class, 'login']);
$router->get('/rebaixar-acesso',                  [UsuariosController::class, 'rebaixar']);
$router->get('/virar-admin',                      [UsuariosController::class, 'promover']);
