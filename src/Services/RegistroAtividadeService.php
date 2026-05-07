<?php


declare(strict_types=1);

namespace App\Services;

use App\Models\RegistroAtividade;
use PDO;

final class RegistroAtividadeService
{
    private PDO $pdo;

    /** @param PDO|null $pdo Permite injetar a conexao em testes. */
    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? \getPdo();
    }

    /** @return list<RegistroAtividade> Retorna todas as RegistroAtividade, da mais nova para a mais antiga. */
    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM registro_atividades ORDER BY id DESC');
        $rows = $stmt->fetchAll();

        $registros = [];
        foreach ($rows as $row) {
            $registros[] = RegistroAtividade::fromRow($row);
        }

        return $registros;
    }
    /**
    GRAVAR: Salva a ação no banco (Item 4 da sua lista)
    */
    public function registrar(int $usuarioId, string $tabela, int $registroId, string $acao, ?string $detalhes = null): bool
    {
        $sql = "INSERT INTO registro_atividades (id, registro_id, usuario_id,tabela, acao, detalhes) 
                VALUES (:id,:registro_id,:usuario_id, :tabela, :acao, :detalhes)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':usuario_id'  => $usuarioId,
            ':tabela'      => $tabela,
            ':registro_id' => $registroId,
            ':acao'        => $acao,
            ':detalhes'    => $detalhes
        ]);
    }

    /**
     * BUSCAR/FILTRAR: Puxa o histórico do banco (Item 5 da sua lista)
     * Graças ao INDEX que criamos no banco, essa busca será instantânea.
     */
    public function buscarPorRegistro(string $tabela, int $registroId): array
    {
        $sql = "SELECT * FROM registro_atividades 
            WHERE tabela = :tabela AND registro_id = :registro_id 
            ORDER BY data DESC"; // Ajustado para 'data'

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':tabela'      => $tabela,
            ':registro_id' => $registroId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}