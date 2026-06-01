<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Services\RegistroAtividadeService;
use App\Services\UsuariosService;

class UsuariosController
{
  private UsuariosService $service;
  private RegistroAtividadeService $registroAtividadeService;

  public function __construct()
  {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
    $pdo = \getPdo();
    $this->service                  = new UsuariosService($pdo);
    $this->registroAtividadeService = new RegistroAtividadeService($pdo);
  }

  /** POST /login-do-botao */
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

  /** GET /usuarios */
  public function index(): void
  {
    $pagina  = max(1, (int)($_GET['pagina'] ?? 1));
    $filtros = [
      'nome'              => trim($_GET['nome'] ?? ''),
      'email'             => trim($_GET['email'] ?? ''),
      'mostrar_deletados' => !empty($_GET['mostrar_deletados']),
    ];

    $dadosPaginados = $this->service->allPaginado($filtros, $pagina, 15);

    View::render('usuarios/index', [
      'title_da_pagina' => 'Usuários',
      'users'           => $dadosPaginados['items'],
      'paginacao'       => $dadosPaginados,
      'filtros'         => $filtros,
    ], 'viacoes/_layout_viacoes');
  }

  /** GET /usuarios/{id} */
  public function show(int $id): void
  {
    $user = $this->service->find($id);

    if (!$user) {
      header('Location: /usuarios');
      exit;
    }

    $historico = $this->registroAtividadeService->findByRegistro('usuarios', $id);

    View::render('usuarios/show_usuario', [
      'title_da_pagina' => 'Visualizar Usuário',
      'user'            => $user,
      'historico'       => $historico,
    ], 'viacoes/_layout_viacoes');
  }

  /** GET /usuarios/create */
  public function create(): void
  {
    View::render('usuarios/create_usuarios', [
      'title_da_pagina' => 'Criar Usuário',
      'old'             => [],
      'errors'          => [],
    ], 'viacoes/_layout_viacoes');
  }

  /** POST /usuarios */
  public function store(): void
  {
    $dados = [
      'nome'              => trim($_POST['nome'] ?? ''),
      'email'             => trim($_POST['email'] ?? ''),
      'senha'             => $_POST['senha'] ?? '',
      'senha_confirmacao' => $_POST['senha_confirmacao'] ?? '',
      'admin'             => (int)($_POST['nivel'] ?? 0),
    ];

    $errors = $this->validarCriacaoUsuario($dados);

    if ($errors !== []) {
      View::render('usuarios/create_usuarios', [
        'title_da_pagina' => 'Criar Usuário',
        'old'             => ['nome' => $dados['nome'], 'email' => $dados['email'], 'nivel' => $dados['admin']],
        'errors'          => $errors,
      ], 'viacoes/_layout_viacoes');
      return;
    }

    $idInserido = $this->service->create($dados);

    if ($idInserido && isset($_SESSION['usuario_id'])) {
      $this->registroAtividadeService->registrar(
        usuarioId:  (int)$_SESSION['usuario_id'],
        tabela:     'usuarios',
        registroId: $idInserido,
        acao:       'CRIAR',
        detalhes:   "Usuário '{$dados['nome']}' cadastrado."
      );
    }

    View::flash('success', "Usuário '{$dados['nome']}' criado com sucesso.");
    header('Location: /usuarios');
    exit;
  }

  /** GET /usuarios/{id}/edit */
  public function edit(int $id): void
  {
    $user = $this->service->find($id);

    if (!$user) {
      header('Location: /usuarios');
      exit;
    }

    View::render('usuarios/edit_usuarios', [
      'title_da_pagina' => 'Editar Usuário',
      'user'            => $user,
      'errors'          => [],
    ], 'viacoes/_layout_viacoes');
  }

  /** POST /usuarios/{id} */
  public function update(int $id): void
  {
    $antigo = $this->service->find($id);

    if (!$antigo) {
      header('Location: /usuarios');
      exit;
    }

    $dados = [
      'nome'              => trim($_POST['nome'] ?? ''),
      'email'             => trim($_POST['email'] ?? ''),
      'senha'             => $_POST['senha'] ?? '',
      'senha_confirmacao' => $_POST['senha_confirmacao'] ?? '',
      'admin'             => (int)($_POST['nivel'] ?? 0),
    ];

    $errors = $this->validarEdicaoUsuario($dados, $id);

    if ($errors !== []) {
      View::render('usuarios/edit_usuarios', [
        'title_da_pagina' => 'Editar Usuário',
        'user'            => $antigo,
        'errors'          => $errors,
      ], 'viacoes/_layout_viacoes');
      return;
    }

    $sucesso = $this->service->update($id, $dados);

    if ($sucesso && isset($_SESSION['usuario_id'])) {
      $alteracoes = [];
      if ($antigo->nome !== $dados['nome']) {
        $alteracoes[] = "Nome: '{$antigo->nome}' -> '{$dados['nome']}'";
      }
      if ($antigo->email !== $dados['email']) {
        $alteracoes[] = "Email: '{$antigo->email}' -> '{$dados['email']}'";
      }
      if ($antigo->admin !== $dados['admin']) {
        $alteracoes[] = "Nível: '" . ($antigo->admin ? 'Admin' : 'Usuário') . "' -> '" . ($dados['admin'] ? 'Admin' : 'Usuário') . "'";
      }
      if (!empty($dados['senha'])) {
        $alteracoes[] = 'Senha alterada.';
      }

      $detalhes = !empty($alteracoes)
        ? 'Campos alterados: ' . implode(', ', $alteracoes)
        : 'Nenhuma alteração de valores.';

      $this->registroAtividadeService->registrar(
        usuarioId:  (int)$_SESSION['usuario_id'],
        tabela:     'usuarios',
        registroId: $id,
        acao:       'EDITAR',
        detalhes:   $detalhes
      );
    }

    View::flash('success', 'Usuário atualizado com sucesso.');
    header('Location: /usuarios');
    exit;
  }

  /** POST /usuarios/{id}/delete */
  public function destroy(int $id): void
  {
    $sucesso = $this->service->delete($id);

    if ($sucesso && isset($_SESSION['usuario_id'])) {
      $this->registroAtividadeService->registrar(
        usuarioId:  (int)$_SESSION['usuario_id'],
        tabela:     'usuarios',
        registroId: $id,
        acao:       'EXCLUIR',
        detalhes:   'Usuário movido para a lixeira (soft delete).'
      );
    }

    View::flash('success', 'Usuário excluído.');
    header('Location: /usuarios');
    exit;
  }

  /** POST /usuarios/{id}/restore */
  public function restore(int $id): void
  {
    $sucesso = $this->service->restore($id);

    if ($sucesso && isset($_SESSION['usuario_id'])) {
      $this->registroAtividadeService->registrar(
        usuarioId:  (int)$_SESSION['usuario_id'],
        tabela:     'usuarios',
        registroId: $id,
        acao:       'RESTAURAR',
        detalhes:   'Usuário restaurado.'
      );
    }

    View::flash('success', 'Usuário restaurado com sucesso.');
    header('Location: /usuarios');
    exit;
  }

  /** GET /rebaixar-acesso — funcionalidade futura */
  public function rebaixar(): void
  {
    header('Location: /usuarios');
    exit;
  }

  /** GET /virar-admin — funcionalidade futura */
  public function promover(): void
  {
    header('Location: /usuarios');
    exit;
  }

  private function validarCriacaoUsuario(array $dados): array
  {
    $errors = [];
    if (empty($dados['nome'])) {
      $errors[] = 'O nome é obrigatório.';
    }
    if (empty($dados['email']) || !filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
      $errors[] = 'Informe um e-mail válido.';
    } elseif ($this->service->emailExiste($dados['email'])) {
      $errors[] = 'Este e-mail já está em uso.';
    }
    if (empty($dados['senha'])) {
      $errors[] = 'A senha é obrigatória.';
    } elseif ($dados['senha'] !== $dados['senha_confirmacao']) {
      $errors[] = 'As senhas não coincidem.';
    }
    return $errors;
  }

  private function validarEdicaoUsuario(array $dados, int $id): array
  {
    $errors = [];
    if (empty($dados['nome'])) {
      $errors[] = 'O nome é obrigatório.';
    }
    if (empty($dados['email']) || !filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
      $errors[] = 'Informe um e-mail válido.';
    } elseif ($this->service->emailExiste($dados['email'], $id)) {
      $errors[] = 'Este e-mail já está em uso por outro usuário.';
    }
    if (!empty($dados['senha']) && $dados['senha'] !== $dados['senha_confirmacao']) {
      $errors[] = 'As senhas não coincidem.';
    }
    return $errors;
  }
}
