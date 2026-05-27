<?php

declare(strict_types=1);

namespace App\Models;

final class Viacao
{
  public function __construct(
    public int $id,
    public string $nome,
    public ?string $logo,
    public ?string $url,
    public ?string $cidade,
    public bool $status,
    public ?string $data_de_alteracao,
    public ?string $data_criacao,
    public ?string $deleted_at = null,
  ) {}

  /** @param array<string, mixed> $row */
  public static function fromRow(array $row): self
  {
    return new self(
      id: (int) $row['id'],
      nome: (string) $row['nome'],
      logo: $row['logo'],
      url: $row['url'],
      cidade: $row['cidade'],
      status: (int) ($row['status'] ?? 0) === 1,

      data_de_alteracao: !empty($row['data_alteracao'])
        ? (new \DateTime($row['data_alteracao']))
          ->setTimezone(new \DateTimeZone('America/Sao_Paulo'))
          ->format('d/m/Y H:i:s')
        : null,

      data_criacao: !empty($row['data_criacao'])
        ? (new \DateTime($row['data_criacao']))
          ->setTimezone(new \DateTimeZone('America/Sao_Paulo'))
          ->format('d/m/Y H:i:s')
        : null,

      deleted_at: !empty($row['deleted_at'])
        ? (new \DateTime($row['deleted_at']))
          ->setTimezone(new \DateTimeZone('America/Sao_Paulo'))
          ->format('d/m/Y H:i:s')
        : null,
    );
  }

  public function deletado(): bool
  {
    return $this->deleted_at !== null;
  }
}
