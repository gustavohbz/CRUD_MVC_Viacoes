<?php

declare(strict_types=1);

namespace App\Models;

/** Representa uma task carregada do banco. */
final class Task
{
    /** Construtor com os campos ja normalizados. */
    /**aqui que eu denomino quais variaveis serão azuis**/
    public function __construct(
        public int $id,
        public string $title,
        public ?string $description,
        public string $isDone,
        public string $createdAt,
        public ?string $updatedAt,
    ) {
    }
    /** @param array<string, mixed> $row Mapeia uma linha do PDO para Task. */
    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            title: (string) $row['title'],
            description: $row['description'] !== null ? (string) $row['description'] : null,
            isDone: (string) $row['is_done'],
            createdAt: (new \DateTime($row['created_at']))->setTimezone(new \DateTimeZone('America/Sao_Paulo'))->format('d/m/Y H:i:s'),
            updatedAt: $row['update_at'] !== null ? (string) $row['update_at'] : null,
        );
    }
}
