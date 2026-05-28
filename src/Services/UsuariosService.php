<?php

declare(strict_types=1);

namespace App\Services;

use PDO;

class UsuariosService
{
  private PDO $pdo;

  public function __construct(PDO $pdo)
  {
    $this->pdo = $pdo;
  }

  public function findAll(): array
  {
    $stmt = $this->pdo->query("
            SELECT *
            FROM usuarios
            WHERE deleted_at IS NULL
            ORDER BY id DESC
        ");

    return $stmt->fetchAll(PDO::FETCH_OBJ);
  }

  public function findById(int $id): object|null
  {
    $stmt = $this->pdo->prepare("
            SELECT *
            FROM usuarios
            WHERE id = :id
            LIMIT 1
        ");

    $stmt->execute([
      'id' => $id
    ]);

    $usuario = $stmt->fetch(PDO::FETCH_OBJ);

    return $usuario ?: null;
  }

  public function create(array $dados): bool
  {
    $stmt = $this->pdo->prepare("
            INSERT INTO usuarios
            (
                nome,
                email,
                senha,
                adimin,
                data_criacao
            )
            VALUES
            (
                :nome,
                :email,
                :senha,
                :adimin,
                NOW()
            )
        ");

    return $stmt->execute([
      'nome' => $dados['nome'],
      'email' => $dados['email'],
      'senha' => password_hash($dados['senha'], PASSWORD_DEFAULT),
      'adimin' => $dados['adimin'],
    ]);
  }

  public function update(int $id, array $dados): bool
  {
    $stmt = $this->pdo->prepare("
            UPDATE usuarios
            SET
                nome = :nome,
                email = :email,
                adimin = :adimin
            WHERE id = :id
        ");

    return $stmt->execute([
      'id' => $id,
      'nome' => $dados['nome'],
      'email' => $dados['email'],
      'adimin' => $dados['adimin'],
    ]);
  }

  public function delete(int $id): bool
  {
    $stmt = $this->pdo->prepare("
            UPDATE usuarios
            SET deleted_at = NOW()
            WHERE id = :id
        ");

    return $stmt->execute([
      'id' => $id
    ]);
  }

  public function login(string $email, string $senha): bool
  {
    $stmt = $this->pdo->prepare("
            SELECT *
            FROM usuarios
            WHERE email = :email
            AND deleted_at IS NULL
            LIMIT 1
        ");

    $stmt->execute([
      'email' => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($senha, $user['senha'])) {

      if (session_status() === PHP_SESSION_NONE) {
        session_start();
      }

      $_SESSION['usuario_id'] = $user['id'];
      $_SESSION['usuario_nome'] = $user['nome'];
      $_SESSION['user_nivel'] = (int)$user['adimin'];

      return true;
    }

    return false;
  }
}
