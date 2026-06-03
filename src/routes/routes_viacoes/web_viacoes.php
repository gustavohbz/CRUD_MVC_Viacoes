<?php

declare(strict_types=1);

/** Arquivo de registro de rotas web. */
use App\Controllers\TaskController;
use App\Controllers\ViacaoController;
use App\Controllers\HomeController;
use App\Controllers\AutenticadorController;

/** @var App\Core\Router $router */
//get ou post é o metodo HTTP que só funciona quando é requisitado,nao tem como entrar via URL
//registra dois caminhos p mesma função
//aqui o primeiro lança vazio e o segundo manda ele ja preenchido, e no segundo ele armazena esses valores, muito usada em laravel
$router->get('/', [HomeController::class, 'index']);
$router->get('/home', [HomeController::class, 'index']);
$router->get('/viacoes', [ViacaoController::class, 'index']);

$router->get('/login', [AutenticadorController::class, 'autenticador']);
$router->get('/usuario-nao-cadastrado', [AutenticadorController::class, 'autenticador']);
$router->get('/logout', [AutenticadorController::class, 'logout']);

$router->post('/login', [AutenticadorController::class, 'login']);

$router->get('/viacoes/create', [ViacaoController::class, 'create']);
$router->post('/viacoes', [ViacaoController::class, 'store']);

$router->get('/viacoes/{id}/edit', [ViacaoController::class, 'edit']);
$router->post('/viacoes/{id}', [ViacaoController::class, 'update']);
$router->post('/viacoes/{id}/delete', [ViacaoController::class, 'destroy']);


//o Router identifica que {id} é um valor dinâmico
//Se acessado /tasks/5/edit, o Router captura o 5 e o passa como argumento válido para o metodo edit($id) do Controller
//Update recebe o id e os novos dados para atualizar aquela tarefa em específico
//no último é deletado,mas somente com metodo POST,pois com isso eu tenho clara intenção de fazer,sendo clicando em um botao em um form