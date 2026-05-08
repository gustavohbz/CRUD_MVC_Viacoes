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
        $stmt = $this->pdo->query('SELECT * FROM viacoes_table ORDER BY id DESC');
        $rows = $stmt->fetchAll();

        $nomeViacoes = [];
        foreach ($rows as $row) {
            $nomeViacoes[] = Viacao::fromRow($row);
        }

        return $nomeViacoes;
    }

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

        $id = (int) $this->pdo->lastInsertId();

        // Log interno original
        $this->logHistorico($nome, 'Criada');

        return $id;
    }

    public function update(
        int $id,
        string $nome,
        string $url,
        ?string $cidade,
        bool $status,
        ?string $logo = null,
        bool $removerLogo = false
    ): bool { // Ajustado para bool

        $sql = 'UPDATE viacoes_table 
            SET nome = :nome, url = :url, cidade = :cidade, status = :status';

        if ($removerLogo) {
            $sql .= ', logo = NULL';
        } elseif ($logo !== null) {
            $sql .= ', logo = :logo';
        }

        $sql .= ' WHERE id = :id';

        $stmt = $this->pdo->prepare($sql);

        $params = [
            'id'     => $id,
            'nome'   => $nome,
            'url'    => $url,
            'cidade' => $cidade,
            'status' => $status ? 1 : 0,
        ];

        if (!$removerLogo && $logo !== null) {
            $params['logo'] = $logo;
        }

        $sucesso = $stmt->execute($params);

        if ($sucesso) {
            $this->logHistorico($nome, 'Editado');
        }

        return $sucesso;
    }

    public function delete(int $id): bool // Ajustado para bool
    {
        $viacao = $this->find($id);

        $stmt = $this->pdo->prepare('DELETE FROM viacoes_table WHERE id = :id');
        $sucesso = $stmt->execute(['id' => $id]);

        if ($sucesso && $viacao !== null) {
            $this->logHistorico($viacao->nome, 'Deletado');
        }

        return $sucesso;
    }

    public function historico(): array
    {
        // Busca da sua tabela original de logs
        $stmt = $this->pdo->query('SELECT * FROM historico ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    private function logHistorico(string $nome, string $acao): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO historico (nome, acao, data) VALUES (:nome, :acao, NOW())'
        );

        $stmt->execute([
            'nome' => $nome,
            'acao' => $acao,
        ]);
    }

    private function uploadFile(array $file): string
    {
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $nomenovo = uniqid() . '.' . $extension;
        $path = __DIR__ . '/../public/uploads/' . $nomenovo;

        move_uploaded_file($file['tmp_name'], $path);

        return $nomenovo;
    }

    public function allAtivas(): array
    {
        $stmt = $this->pdo->query(
            'SELECT * FROM viacoes_table WHERE status = 1 ORDER BY id ASC LIMIT 10'
        );

        $rows = $stmt->fetchAll();

        $brands = [];
        foreach ($rows as $row) {
            $brands[] = Viacao::fromRow($row);
        }

        return $brands;
    }
}