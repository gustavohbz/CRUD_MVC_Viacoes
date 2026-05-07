<?php


declare(strict_types=1);

namespace App\Services;

use App\Models\Usuarios;
use PDO;

final class UsuariosService
{
    private PDO $pdo;

    /** @param PDO|null $pdo Permite injetar a conexao em testes. */
    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? \getPdo();
    }

    /** @return list<Usuarios> Retorna todas as RegistroAtividade, da mais nova para a mais antiga. */
    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM usuarios ORDER BY id DESC');
        $rows = $stmt->fetchAll();

        $registros = [];
        foreach ($rows as $row) {
            $registros[] = Usuarios::fromRow($row);
        }

        return $registros;
    }

    /**
     * GRAVAR: Salva a ação no banco (Item 4 da sua lista)
     */
    public function registrar(int $id,string $nome,string $email,string $senha,string $data_criacao,int $admin): bool
    {
        $sql = "INSERT INTO usuarios (id, nome, email,senha, data_criacao, admin) 
                VALUES (:id,:nome,:email, :senha, :data_criacao, :admin)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':nome' => $nome,
            ':email' => $email,
            ':senha' => $senha,
            ':data_criacao' => $data_criacao,
            ':admin' => $admin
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
            ':tabela' => $tabela,
            ':registro_id' => $registroId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}