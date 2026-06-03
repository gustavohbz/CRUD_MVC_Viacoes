<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Viacao;
use PDO;

final class ViacaoService
{
  private PDO $pdo;

  public function __construct(?PDO $pdo = null)
  {
    $this->pdo = $pdo ?? \getPdo();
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
    if (!empty($filtros['cidade'])) {
      $conditions[] = 'cidade LIKE :cidade';
      $params['cidade'] = '%' . $filtros['cidade'] . '%';
    }
    if ($filtros['status'] !== '') {
      $conditions[] = 'status = :status';
      $params['status'] = (int)$filtros['status'];
    }

    $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

    $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM viacoes $where");
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();

    $offset = ($pagina - 1) * $porPagina;
    $stmt = $this->pdo->prepare("SELECT * FROM viacoes $where ORDER BY id DESC LIMIT :limit OFFSET :offset");
    foreach ($params as $k => $v) {
      $stmt->bindValue(":$k", $v);
    }
    $stmt->bindValue(':limit', $porPagina, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return [
      'items'         => array_map(fn($r) => Viacao::fromRow($r), $stmt->fetchAll()),
      'total'         => $total,
      'pagina_atual'  => $pagina,
      'total_paginas' => max(1, (int)ceil($total / $porPagina)),
      'por_pagina'    => $porPagina,
    ];
  }

  public function find(int $id): ?Viacao
  {
    $stmt = $this->pdo->prepare('SELECT * FROM viacoes WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return is_array($row) ? Viacao::fromRow($row) : null;
  }

  public function findById(int $id): ?Viacao
  {
    return $this->find($id);
  }

  public function create(array $dados): int
  {
    $logo = null;
    if (!empty($_FILES['logo']['name'])) {
      $logo = $this->uploadFile($_FILES['logo']);
    }

    $stmt = $this->pdo->prepare(
      'INSERT INTO viacoes (nome, url, cidade, status, logo) VALUES (:nome, :url, :cidade, :status, :logo)'
    );
    $stmt->execute([
      'nome'   => $dados['nome'],
      'url'    => $dados['url'] ?? '',
      'cidade' => $dados['cidade'] ?? null,
      'status' => (int)($dados['status'] ?? 0),
      'logo'   => $logo,
    ]);
    return (int)$this->pdo->lastInsertId();
  }

  public function update(int $id, array $dados): bool
  {
    $original = $this->find($id);
    $logoAtual = $original?->logo;

    if (!empty($_POST['remover_logo'])) {
      $logoAtual = null;
    } elseif (!empty($_FILES['logo']['name'])) {
      $logoAtual = $this->uploadFile($_FILES['logo']);
    }

    $stmt = $this->pdo->prepare(
      'UPDATE viacoes SET nome=:nome, url=:url, cidade=:cidade, status=:status, logo=:logo WHERE id=:id'
    );
    return $stmt->execute([
      'id'     => $id,
      'nome'   => $dados['nome'],
      'url'    => $dados['url'] ?? '',
      'cidade' => $dados['cidade'] ?? null,
      'status' => (int)($dados['status'] ?? 0),
      'logo'   => $logoAtual,
    ]);
  }

  public function delete(int $id): bool
  {
    $stmt = $this->pdo->prepare('UPDATE viacoes SET deleted_at = NOW() WHERE id=:id AND deleted_at IS NULL');
    return $stmt->execute(['id' => $id]);
  }

  public function restore(int $id): bool
  {
    $stmt = $this->pdo->prepare('UPDATE viacoes SET deleted_at = NULL WHERE id=:id');
    return $stmt->execute(['id' => $id]);
  }

  public function allAtivas(): array
  {
    $stmt = $this->pdo->query(
      'SELECT * FROM viacoes WHERE status=1 AND deleted_at IS NULL ORDER BY id ASC LIMIT 10'
    );
    return array_map(fn($r) => Viacao::fromRow($r), $stmt->fetchAll());
  }

  private function uploadFile(array $file): string
  {
    $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $nome = md5(uniqid((string)rand(), true)) . '.' . $ext;
    $path = __DIR__ . '/../public/uploads/' . $nome;
    return move_uploaded_file($file['tmp_name'], $path) ? $nome : '';
  }
}
