<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Viacao;
use PDO;

/** Concentra operacoes de CRUD e mapeamento de Viacao. */
final class CoffeeBrandService
{
    private PDO $pdo;

    /** @param PDO|null $pdo Permite injetar a conexao em testes. */
    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? \getPdo();
    }

    /** @return list<Viacao> Retorna todas as marcas, da mais nova para a mais antiga. */
    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM viacoes_table ORDER BY id DESC');
        $rows = $stmt->fetchAll();

        $brands = [];
        foreach ($rows as $row) {
            $brands[] = Viacao::fromRow($row);
        }

        return $brands;
    }

    /** @return Viacao|null Retorna null quando o id nao existe. */
    public function find(int $id): ?Viacao
    {
        $stmt = $this->pdo->prepare('SELECT * FROM viacoes_table WHERE id = :id');
        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();
        if (!is_array($row)) {
            return null;
        }

        return Viacao::fromRow($row);
    }

    /** Cria uma marca e retorna o id gerado. */
    public function create(
        string $nome,
        string $url,
        ?string $cidade,
        bool $status,
        ?array $file = null
    ): int {

        $logo = null;

        // upload logic
        if ($file && isset($file['name']) && $file['name'] !== '') {
            $logo = $this->uploadFile($file);
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO viacoes_table 
        (nome, url, cidade, status, logo)
        VALUES
        (:nome, :url, :cidade, :status, :logo)'
        );

        $stmt->execute([
            'nome'   => $nome,
            'url'    => $url,
            'cidade' => $cidade,
            'status' => $status ? 1 : 0,
            'logo'   => $logo
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /** Atualiza os campos de uma marca existente. */
    public function update(int $id, string $nome, string $url, ?string $cidade, bool $status): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE viacoes_table 
             SET nome = :nome, url = :url, cidade = :cidade, status = :status 
             WHERE id = :id'
        );

        $stmt->execute([
            'id'     => $id,
            'nome'   => $nome,
            'url'    => $url,
            'cidade' => $cidade,
            'status' => $status ? 1 : 0, // Converte true/false para 1/0
        ]);
    }

    /** Remove uma marca pelo id. */
    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM viacoes_table WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
    private function uploadFile(array $file): string
    {
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);

        $nomenovo = uniqid() . '.' . $extension;

        $path = __DIR__ . '/../public/uploads/' . $nomenovo;

        move_uploaded_file($file['tmp_name'], $path);

        return $nomenovo;
    }
}
