<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Usuarios;
use PDO;

class UsuariosService
{
  private PDO $pdo;

  public function __construct(PDO $pdo)
  {
    $this->pdo = $pdo;
  }

  public function login(string $email, string $senha): bool
  {
    $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = :email AND deleted_at IS NULL");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($senha, $user['senha'])) {
      if (session_status() === PHP_SESSION_NONE) {
        session_start();
      }
      $_SESSION['usuario_id']  = $user['id'];
      $_SESSION['usuario_nome'] = $user['nome'];
      $_SESSION['user_nivel']  = (int)$user['admin'];
      return true;
    }
    return false;
  }

  public function allPaginado(array $filtros, int $pagina, int $porPagina): array
  {
    $conditions = [];
    $params     = [];

    if (empty($filtros['mostrar_deletados'])) {
      $conditions[] = 'deleted_at IS NULL';
    }
    if (!empty($filtros['nome'])) {
      $conditions[] = 'nome LIKE :nome';
      $params['nome'] = '%' . $filtros['nome'] . '%';
    }
    if (!empty($filtros['email'])) {
      $conditions[] = 'email LIKE :email';
      $params['email'] = '%' . $filtros['email'] . '%';
    }

    $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

    $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM usuarios $where");
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();

    $offset = ($pagina - 1) * $porPagina;
    $stmt = $this->pdo->prepare("SELECT * FROM usuarios $where ORDER BY id DESC LIMIT :limit OFFSET :offset");
    foreach ($params as $k => $v) {
      $stmt->bindValue(":$k", $v);
    }
    $stmt->bindValue(':limit', $porPagina, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return [
      'items'         => array_map(fn($r) => Usuarios::fromRow($r), $stmt->fetchAll()),
      'total'         => $total,
      'pagina_atual'  => $pagina,
      'total_paginas' => max(1, (int)ceil($total / $porPagina)),
      'por_pagina'    => $porPagina,
    ];
  }

  public function find(int $id): ?Usuarios
  {
    $stmt = $this->pdo->prepare('SELECT * FROM usuarios WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return is_array($row) ? Usuarios::fromRow($row) : null;
  }

  public function emailExiste(string $email, ?int $excluirId = null): bool
  {
    if ($excluirId !== null) {
      $stmt = $this->pdo->prepare('SELECT id FROM usuarios WHERE email=:email AND id != :id');
      $stmt->execute(['email' => $email, 'id' => $excluirId]);
    } else {
      $stmt = $this->pdo->prepare('SELECT id FROM usuarios WHERE email=:email');
      $stmt->execute(['email' => $email]);
    }
    return (bool)$stmt->fetch();
  }

  public function create(array $dados): int
  {
    $stmt = $this->pdo->prepare(
      'INSERT INTO usuarios (nome, email, senha, admin) VALUES (:nome, :email, :senha, :admin)'
    );
    $stmt->execute([
      'nome'  => $dados['nome'],
      'email' => $dados['email'],
      'senha' => password_hash($dados['senha'], PASSWORD_DEFAULT),
      'admin' => (int)($dados['admin'] ?? 0),
    ]);
    return (int)$this->pdo->lastInsertId();
  }

  public function update(int $id, array $dados): bool
  {
    if (!empty($dados['senha'])) {
      $stmt = $this->pdo->prepare(
        'UPDATE usuarios SET nome=:nome, email=:email, senha=:senha, admin=:admin WHERE id=:id'
      );
      return $stmt->execute([
        'id'    => $id,
        'nome'  => $dados['nome'],
        'email' => $dados['email'],
        'senha' => password_hash($dados['senha'], PASSWORD_DEFAULT),
        'admin' => (int)($dados['admin'] ?? 0),
      ]);
    }

    $stmt = $this->pdo->prepare(
      'UPDATE usuarios SET nome=:nome, email=:email, admin=:admin WHERE id=:id'
    );
    return $stmt->execute([
      'id'    => $id,
      'nome'  => $dados['nome'],
      'email' => $dados['email'],
      'admin' => (int)($dados['admin'] ?? 0),
    ]);
  }

  public function delete(int $id): bool
  {
    $stmt = $this->pdo->prepare('UPDATE usuarios SET deleted_at = NOW() WHERE id=:id AND deleted_at IS NULL');
    return $stmt->execute(['id' => $id]);
  }

  public function restore(int $id): bool
  {
    $stmt = $this->pdo->prepare('UPDATE usuarios SET deleted_at = NULL WHERE id=:id');
    return $stmt->execute(['id' => $id]);
  }
}
