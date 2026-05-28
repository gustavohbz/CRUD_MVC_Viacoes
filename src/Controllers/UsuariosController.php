<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Services\UsuariosService;

class UsuariosController
{
  private UsuariosService $service;

  public function __construct()
  {
    $pdo = \getPdo();
    $this->service = new UsuariosService($pdo);
  }

  /**
   * Lista todos os usuários
   * GET /usuarios
   */
  public function index(): void
  {
    $usuarios = $this->service->findAll();

    echo View::render('usuarios/index', [
      'title' => 'Usuários',
      'users' => $usuarios
    ]);
  }

  /**
   * Exibe formulário de criação
   * GET /usuarios/create
   */
  public function create(): void
  {
    echo View::render('usuarios/create_usuarios', [
      'title' => 'Criar Usuário'
    ]);
  }

  /**
   * Salva novo usuário
   * POST /usuarios
   */
  public function store(): void
  {
    $dados = [
      'nome' => trim($_POST['nome'] ?? ''),
      'email' => trim($_POST['email'] ?? ''),
      'senha' => trim($_POST['senha'] ?? ''),
      'nivel' => (int)($_POST['nivel'] ?? 0),
    ];

    $this->service->create($dados);

    header('Location: /usuarios');
    exit;
  }

  /**
   * Exibe formulário de edição
   * GET /usuarios/{id}/edit
   */
  public function edit(array $params): void
  {
    $id = (int)($params['id'] ?? 0);

    $usuario = $this->service->findById($id);

    if (!$usuario) {
      http_response_code(404);
      echo 'Usuário não encontrado.';
      return;
    }

    echo View::render('usuarios/edit_usuarios', [
      'title' => 'Editar Usuário',
      'user' => $usuario
    ]);
  }

  /**
   * Atualiza usuário
   * POST /usuarios/{id}
   */
  public function update(array $params): void
  {
    $id = (int)($params['id'] ?? 0);

    $dados = [
      'nome' => trim($_POST['nome'] ?? ''),
      'email' => trim($_POST['email'] ?? ''),
      'nivel' => (int)($_POST['nivel'] ?? 0),
    ];

    $this->service->update($id, $dados);

    header('Location: /usuarios');
    exit;
  }

  /**
   * Exclui usuário
   * POST /usuarios/{id}/delete
   */
  public function destroy(array $params): void
  {
    $id = (int)($params['id'] ?? 0);

    $this->service->delete($id);

    header('Location: /usuarios');
    exit;
  }

  /**
   * Processa login
   * POST /login-do-botao
   */
  public function login(): void
  {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if ($this->service->login($email, $senha)) {
      header('Location: /viacoes');
    } else {
      header('Location: /login?erro=1');
    }

    exit;
  }

  /**
   * Rebaixa admin para usuário comum
   * GET /rebaixar-acesso
   */
  public function rebaixar(): void
  {
    $_SESSION['user_nivel'] = 0;

    header('Location: /viacoes');
    exit;
  }

  /**
   * Promove usuário para admin
   * GET /virar-admin
   */
  public function promover(): void
  {
    $_SESSION['user_nivel'] = 1;

    header('Location: /viacoes');
    exit;
  }
}
