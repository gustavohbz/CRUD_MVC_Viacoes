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
        $sql = "SELECT r.*, u.nome AS nome_usuario 
                FROM registro_atividades r
                LEFT JOIN usuarios u ON r.usuario_id = u.id
                ORDER BY r.id DESC";

        $stmt = $this->pdo->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $registros = [];
        foreach ($rows as $row) {
            $obj = RegistroAtividade::fromRow($row);
            // CORRIGIDO: Mudado de 'Admin' para 'Sistema' ou 'Desconhecido'
            $obj->nomeUsuario = $row['nome_usuario'] ?? 'Sistema';
            $registros[] = $obj;
        }

        return $registros;
    }

    /**
     * GRAVAR: Salva a ação no banco com o nome da viação isolado.
     */
    public function registrar(
        int $usuarioId,
        string $tabela,
        int $registroId,
        string $nomeViacao, // <--- Movido para cá (antes do opcional)
        string $acao,
        ?string $detalhes = null
    ): bool {

        $sql = "INSERT INTO registro_atividades (registro_id, usuario_id, tabela,nome_viacoes, acao, detalhes, data) 
                VALUES (:registro_id, :usuario_id, :tabela,:nome_viacoes, :acao, :detalhes, NOW())";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':registro_id' => $registroId,
            ':usuario_id'  => $usuarioId,
            ':tabela'      => $tabela,
            ':nome_viacoes'        => $nomeViacao,
            ':acao'        => $acao,
            ':detalhes'    => $detalhes
        ]);
    }

    public function buscarPorRegistro(string $tabela, int $registroId): array
    {
        $sql = "SELECT r.*, u.nome AS nome_usuario 
            FROM registro_atividades r
            LEFT JOIN usuarios u ON r.usuario_id = u.id
            WHERE r.tabela = :tabela AND r.registro_id = :registro_id 
            ORDER BY r.data DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':tabela' => $tabela, ':registro_id' => $registroId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $registros = [];
        foreach ($rows as $row) {
            $obj = RegistroAtividade::fromRow($row);
            $obj->nomeUsuario = $row['nome_usuario'] ?? 'Sistema';
            $registros[] = $obj;
        }

        return $registros;
    }
}