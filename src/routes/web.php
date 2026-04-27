<?php

declare(strict_types=1);

/** Arquivo de registro de rotas web. */
use App\Controllers\TaskController;
use App\Controllers\CoffeeBrandsController;

/** @var App\Core\Router $router */
//get ou post é o metodo HTTP que só funciona quando é requisitado,nao tem como entrar via URL
$router->get('/', [TaskController::class, 'index']);
$router->get('/tasks', [TaskController::class, 'index']);
//registra dois caminhos p mesma função
$router->get('/tasks/create', [TaskController::class, 'create']);
$router->post('/tasks', [TaskController::class, 'store']);
//aqui o primeiro lança vazio e o segundo manda ele ja preenchido, e no segundo ele armazena esses valores, muito usada em laravel

$router->get('/tasks/{id}/edit', [TaskController::class, 'edit']);
$router->post('/tasks/{id}', [TaskController::class, 'update']);
$router->post('/tasks/{id}/delete', [TaskController::class, 'destroy']);

$router->get('/brands', [CoffeeBrandsController::class, 'index']);

$router->get('/brands/create', [CoffeeBrandsController::class, 'create']);
$router->post('/brands', [CoffeeBrandsController::class, 'store']);

$router->get('/brands/{id}/edit', [CoffeeBrandsController::class, 'edit']);
$router->post('/brands/{id}', [CoffeeBrandsController::class, 'update']);
$router->post('/brands/{id}/delete', [CoffeeBrandsController::class, 'destroy']);
//o Router identifica que {id} é um valor dinâmico
//Se acessado /tasks/5/edit, o Router captura o 5 e o passa como argumento válido para o metodo edit($id) do Controller
//Update recebe o id e os novos dados para atualizar aquela tarefa em específico
//no último é deletado,mas somente com metodo POST,pois com isso eu tenho clara intenção de fazer,sendo clicando em um botao em um form