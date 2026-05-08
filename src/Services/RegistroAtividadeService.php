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
        // Adicionado JOIN para pegar o nome do usuário no histórico geral
        $sql = "SELECT r.*, u.nome AS nome_usuario 
                FROM registro_atividades r
                LEFT JOIN usuarios u ON r.usuario_id = u.id
                ORDER BY r.id DESC";

        $stmt = $this->pdo->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $registros = [];
        foreach ($rows as $row) {
            $obj = RegistroAtividade::fromRow($row);
            // Injeção manual do nome vindo do JOIN
            $obj->nomeUsuario = $row['nome_usuario'] ?? 'Admin'; // Forçamos o nome amigável aqui pois,a parte de login esta congelada
            $registros[] = $obj;
        }

        return $registros;
    }

    /**
     * GRAVAR: Salva a ação no banco (Item 4 da sua lista)
     */
    public function registrar(int $usuarioId, string $tabela, int $registroId, string $acao, ?string $detalhes = null): bool
    {
        // ⚠️ CORREÇÃO: Removemos a coluna 'id' do INSERT.
        // O banco vai gerar o ID do log sozinho (1, 2, 3...).
        $sql = "INSERT INTO registro_atividades (registro_id, usuario_id, tabela, acao, detalhes) 
                VALUES (:registro_id, :usuario_id, :tabela, :acao, :detalhes)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':registro_id' => $registroId, // O 84 entra aqui como referência
            ':usuario_id'  => $usuarioId,
            ':tabela'      => $tabela,
            ':acao'        => $acao,
            ':detalhes'    => $detalhes
        ]);
    }

    /**
     * BUSCAR/FILTRAR: Puxa o histórico do banco (Item 5 da sua lista)
     * Graças ao INDEX que criamos no banco, essa busca será instantânea.
     */
    /** @return list<RegistroAtividade> */
    public function buscarPorRegistro(string $tabela, int $registroId): array
    {
        // 1. O SQL precisa do apelido (AS nome_usuario)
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
            // 2. Cria o objeto "azul" básico
            $obj = RegistroAtividade::fromRow($row);

            // 3. AQUI ESTÁ O SEGREDO: Injetar o nome que veio do JOIN
            // Se essa linha não existir, o objeto fica com o nomeUsuario nulo (Sistema)
            $obj->nomeUsuario = $row['nome_usuario'] ?? 'Sistema';

            $registros[] = $obj;
        }

        return $registros;
    }
}