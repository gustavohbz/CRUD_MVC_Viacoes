<?php

declare(strict_types=1);

namespace App\Models;

/** Representa uma marca de viação carregada do banco. */
final class Viacao
{
    /** Construtor com os campos já normalizados. */
    public function __construct(
        public int $id,
        public string $nome,
        public ?string $logo,
        public string $url,
        public string $cidade,
        public bool $status,
        public ?string $data_de_alteracao,
        public ?string $data_criacao,
    ) {
    }

    /** @param array<string, mixed> $row Mapeia uma linha do PDO para Viacao. */
    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            nome: (string) $row['nome'],
            logo: $row['logo'] !== null ? (string) $row['logo'] : null,
            url: (string) $row['url'],
            cidade: (string) $row['cidade'],

            // GARANTIA: Se o banco retornar 1, vira true. Caso contrário, false.
            status: (int)$row['status'] === 1,

            // Ajuste das datas para o fuso horário correto e nomes certos
            data_de_alteracao: $row['data_de_alteracao'] !== null
                ? (new \DateTime($row['data_de_alteracao']))->setTimezone(new \DateTimeZone('America/Sao_Paulo'))->format('d/m/Y H:i:s')
                : null,

            data_criacao: $row['data_criacao'] !== null
                ? (new \DateTime($row['data_criacao']))->setTimezone(new \DateTimeZone('America/Sao_Paulo'))->format('d/m/Y H:i:s')
                : null,
        );
    }
}