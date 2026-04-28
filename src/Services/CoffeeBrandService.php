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
    public function create(string $brand, ?string $description, bool $isImported): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO viacoes_table (brand, description, is_imported) VALUES (:brand, :description, :is_imported)'
        );

        $stmt->execute([
            'brand' => $brand,
            'description' => $description,
            'is_imported' => $isImported ? 1 : 0,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /** Atualiza os campos de uma marca existente. */
    public function update(int $id, string $nome, string $url, ?string $cidade, bool $isImported): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE viacoes_table SET nome = :brand, cidade = :description,url = :url , status= :is_imported WHERE id = :id'
        );

        $stmt->execute([
            'id' => $id,
            'brand' => $nome,
            'url' => $url,
            'description' => $cidade,
            'is_imported' => $isImported ? 1 : 0,
        ]);
    }

    /** Remove uma marca pelo id. */
    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM viacoes_table WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
