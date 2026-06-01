<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\RegistroAtividade;
use PDO;

final class RegistroAtividadeService
{
  private PDO $pdo;

  public function __construct(?PDO $pdo = null)
  {
    $this->pdo = $pdo ?? \getPdo();
  }

  public function all(): array
  {
    $sql = "SELECT r.*, u.nome AS nome_usuario, v.nome as nome_viacao
                FROM registro_atividades r
                LEFT JOIN usuarios u ON r.usuario_id = u.id
                LEFT JOIN viacoes v ON r.registro_id = v.id
                ORDER BY r.id DESC";

    $stmt = $this->pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $registros = [];
    foreach ($rows as $row) {
      $obj = RegistroAtividade::fromRow($row);
      $registros[] = $obj;
    }
    return $registros;
  }

  public function findByRegistro(string $tabela, int $registroId): array
  {
    $sql = "SELECT r.*, u.nome AS nome_usuario, v.nome AS nome_viacao
            FROM registro_atividades r
            LEFT JOIN usuarios u ON r.usuario_id = u.id
            LEFT JOIN viacoes v ON r.registro_id = v.id AND r.tabela = 'viacoes'
            WHERE r.tabela = :tabela AND r.registro_id = :registro_id
            ORDER BY r.id DESC";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute(['tabela' => $tabela, 'registro_id' => $registroId]);
    return array_map(
      fn($row) => RegistroAtividade::fromRow($row),
      $stmt->fetchAll(PDO::FETCH_ASSOC)
    );
  }

  /**
   * GRAVAR: Salva a ação no banco com o nome da viação isolado.
   */
  public function registrar(
    int $usuarioId,
    string $tabela,
    int $registroId,
    string $acao,
    ?string $detalhes = null
  ): bool {

    $sql = "INSERT INTO registro_atividades (usuario_id, tabela, registro_id, acao, detalhes, data_hora)
        VALUES (:usuario_id, :tabela, :registro_id, :acao, :detalhes, NOW())";

    $stmt = $this->pdo->prepare($sql);

    return $stmt->execute([
      ':usuario_id'  => $usuarioId,
      ':tabela'      => $tabela,
      ':registro_id' => $registroId,
      ':acao'        => $acao,
      ':detalhes'    => $detalhes
    ]);
  }

}
