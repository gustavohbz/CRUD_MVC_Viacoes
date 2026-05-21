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

    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM viacoes ORDER BY id DESC');
        $rows = $stmt->fetchAll();

        $nomeViacoes = [];
        foreach ($rows as $row) {
            $nomeViacoes[] = Viacao::fromRow($row);
        }

        return $nomeViacoes;
    }

    public function find(int $id): ?Viacao
    {
        $stmt = $this->pdo->prepare('SELECT * FROM viacoes WHERE id = :id');
        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();
        if (!is_array($row)) {
            return null;
        }
        return Viacao::fromRow($row);
    }

    public function create(
        string $nome,
        string $url,
        ?string $cidade,
        bool $status,
        ?array $file = null
    ): int {
        $logo = null;

        if ($file && isset($file['name']) && $file['name'] !== '') {
            $logo = $this->uploadFile($file);
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO viacoes 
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

        $id = (int) $this->pdo->lastInsertId();

        return $id;
    }

    public function update(
        int $id,
        string $nome,
        string $url,
        ?string $cidade,
        bool $status,
        ?array $logo = null,
        bool $removerLogo = false
    ): bool {
        $original = $this->find($id);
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

        $sucesso = $stmt->execute([
            'id'     => $id,
            'nome'   => $nome,
            'url'    => $url,
            'cidade' => $cidade,
            'status' => $status ? 1 : 0,
            'logo'   => $nomeLogoParaBanco
        ]);

        return $sucesso;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM viacoes WHERE id = :id');
        $sucesso = $stmt->execute(['id' => $id]);
        return $sucesso;
    }
    private function uploadFile(array $file): string
    {
        // Forçar extensão minúscula para evitar BO no Linux
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        // Hash MD5 + Uniqid para garantir que o nome seja único e seguro
        $nomenovo = md5(uniqid((string)rand(), true)) . '.' . $extension;

        // Ajuste de caminho: verifique se a pasta existe
        $path = __DIR__ . '/../public/uploads/' . $nomenovo;

        if (move_uploaded_file($file['tmp_name'], $path)) {
            return $nomenovo;
        }

        return ''; // Caso o upload falhe
    }
    public function allAtivas(): array
    {
        $stmt = $this->pdo->query(
            'SELECT * FROM viacoes WHERE status = 1 ORDER BY id ASC LIMIT 10'
        );

        $rows = $stmt->fetchAll();

        $brands = [];
        foreach ($rows as $row) {
            $brands[] = Viacao::fromRow($row);
        }

        return $brands;
    }
}