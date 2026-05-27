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

  // ------------------------------------------------------------------
  // LISTAGEM
  // ------------------------------------------------------------------

  /**
   * Listagem paginada com filtros — retorna apenas NÃO deletados.
   *
   * @param  array{nome?: string, cidade?: string, status?: string} $filtros
   * @return array{items: list<Viacao>, total: int, pagina: int, por_pagina: int, total_paginas: int}
   */
  public function allPaginado(array $filtros = [], int $pagina = 1, int $porPagina = 15): array
  {
    [$where, $params] = $this->buildWhere($filtros);

    $stmtTotal = $this->pdo->prepare("SELECT COUNT(*) FROM viacoes {$where}");
    $stmtTotal->execute($params);
    $total = (int) $stmtTotal->fetchColumn();

    $totalPaginas = max(1, (int) ceil($total / $porPagina));
    $pagina       = max(1, min($pagina, $totalPaginas));
    $offset       = ($pagina - 1) * $porPagina;

    $stmt = $this->pdo->prepare(
      "SELECT * FROM viacoes {$where} ORDER BY id DESC LIMIT :limit OFFSET :offset"
    );
    foreach ($params as $key => $value) {
      $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit',  $porPagina, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset,    PDO::PARAM_INT);
    $stmt->execute();

    $items = [];
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
      $items[] = Viacao::fromRow($row);
    }

    return [
      'items'         => $items,
      'total'         => $total,
      'pagina'        => $pagina,
      'por_pagina'    => $porPagina,
      'total_paginas' => $totalPaginas,
    ];
  }

  /**
   * all() original mantido para não quebrar HomeController e historico.
   * Agora filtra deleted_at IS NULL.
   */
  public function all(): array
  {
    $stmt = $this->pdo->query(
      'SELECT * FROM viacoes WHERE deleted_at IS NULL ORDER BY id DESC'
    );
    $rows   = $stmt->fetchAll();
    $result = [];
    foreach ($rows as $row) {
      $result[] = Viacao::fromRow($row);
    }
    return $result;
  }

  // ------------------------------------------------------------------
  // CRUD
  // ------------------------------------------------------------------

  /** Busca pelo id — ativa ou deletada. */
  public function find(int $id): ?Viacao
  {
    $stmt = $this->pdo->prepare('SELECT * FROM viacoes WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return is_array($row) ? Viacao::fromRow($row) : null;
  }

  public function create(
    string  $nome,
    string  $url,
    ?string $cidade,
    bool    $status,
    ?array  $file = null
  ): int {
    $logo = null;
    if ($file && isset($file['name']) && $file['name'] !== '') {
      $logo = $this->uploadFile($file);
    }

    $stmt = $this->pdo->prepare(
      'INSERT INTO viacoes (nome, url, cidade, status, logo)
             VALUES (:nome, :url, :cidade, :status, :logo)'
    );
    $stmt->execute([
      'nome'   => $nome,
      'url'    => $url,
      'cidade' => $cidade,
      'status' => $status ? 1 : 0,
      'logo'   => $logo,
    ]);
    return (int) $this->pdo->lastInsertId();
  }

  public function update(
    int     $id,
    string  $nome,
    string  $url,
    ?string $cidade,
    bool    $status,
    ?array  $logo = null,
    bool    $removerLogo = false
  ): bool {
    $original          = $this->find($id);
    $nomeLogoParaBanco = $original ? $original->logo : null;

    if ($removerLogo) {
      $nomeLogoParaBanco = null;
    } elseif ($logo !== null && isset($logo['tmp_name']) && $logo['name'] !== '') {
      $nomeLogoParaBanco = $this->uploadFile($logo);
    }

    $stmt = $this->pdo->prepare(
      'UPDATE viacoes
             SET nome = :nome, url = :url, cidade = :cidade, status = :status, logo = :logo
             WHERE id = :id'
    );
    return $stmt->execute([
      'id'     => $id,
      'nome'   => $nome,
      'url'    => $url,
      'cidade' => $cidade,
      'status' => $status ? 1 : 0,
      'logo'   => $nomeLogoParaBanco,
    ]);
  }

  // ------------------------------------------------------------------
  // SOFT DELETE / RESTORE
  // ------------------------------------------------------------------

  /** Soft delete — preenche deleted_at, não apaga o registro. */
  public function softDelete(int $id): bool
  {
    $stmt = $this->pdo->prepare(
      'UPDATE viacoes SET deleted_at = NOW() WHERE id = :id AND deleted_at IS NULL'
    );
    return $stmt->execute(['id' => $id]);
  }

  /** Restaura um registro deletado. */
  public function restore(int $id): bool
  {
    $stmt = $this->pdo->prepare(
      'UPDATE viacoes SET deleted_at = NULL WHERE id = :id AND deleted_at IS NOT NULL'
    );
    return $stmt->execute(['id' => $id]);
  }

  // ------------------------------------------------------------------
  // HELPERS
  // ------------------------------------------------------------------

  public function allAtivas(): array
  {
    $stmt = $this->pdo->query(
      'SELECT * FROM viacoes WHERE status = 1 AND deleted_at IS NULL ORDER BY id ASC LIMIT 10'
    );
    $rows   = $stmt->fetchAll();
    $brands = [];
    foreach ($rows as $row) {
      $brands[] = Viacao::fromRow($row);
    }
    return $brands;
  }

  /**
   * Monta WHERE + params a partir dos filtros.
   * Sempre exclui deletados.
   *
   * @param  array{nome?: string, cidade?: string, status?: string} $filtros
   * @return array{0: string, 1: array<string, mixed>}
   */
  private function buildWhere(array $filtros): array
  {
    $conditions = ['deleted_at IS NULL'];
    $params     = [];

    if (!empty($filtros['nome'])) {
      $conditions[]    = 'nome LIKE :nome';
      $params[':nome'] = '%' . $filtros['nome'] . '%';
    }

    if (!empty($filtros['cidade'])) {
      $conditions[]      = 'cidade LIKE :cidade';
      $params[':cidade'] = '%' . $filtros['cidade'] . '%';
    }

    if (isset($filtros['status']) && $filtros['status'] !== '') {
      $conditions[]      = 'status = :status';
      $params[':status'] = (int) $filtros['status'];
    }

    return ['WHERE ' . implode(' AND ', $conditions), $params];
  }

  private function uploadFile(array $file): string
  {
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $nomenovo  = md5(uniqid((string) rand(), true)) . '.' . $extension;
    $path      = __DIR__ . '/../public/uploads/' . $nomenovo;

    if (move_uploaded_file($file['tmp_name'], $path)) {
      return $nomenovo;
    }
    return '';
  }
}
