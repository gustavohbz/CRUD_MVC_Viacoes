<?php

declare(strict_types=1);

namespace App\Models;

/** Representa uma task carregada do banco. */
final class Viacao
{
    /** Construtor com os campos ja normalizados. */
    /**aqui que eu denomino quais variaveis serão azuis**/
    public function __construct(
        public int $id,
        public string $nome,
        public ?string $logo,
        public string $url,
        public string $cidade,
        public ?string $status,
        public ?string $data_de_alteracao,
        public ?string $data_criacao,
    ) {
    }

    /** @param array<string, mixed> $row Mapeia uma linha do PDO para Task. */
    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            nome: (string) $row['nome'],
            logo: $row['logo'] !== null ? (string) $row['logo'] : null,
            url: (string) $row['status'],
            cidade: (string) $row['cidade'],
            status: (string) $row['status'],
            data_de_alteracao: (new \DateTime($row['data_criacao']))->setTimezone(new \DateTimeZone('America/Sao_Paulo'))->format('d/m/Y H:i:s'),
            data_criacao: $row['data_de_alteracao'] !== null ? (string) $row['data_de_alteracao'] : null,
        );
    }
}
