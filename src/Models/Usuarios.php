<?php

declare(strict_types=1);

namespace App\Models;

class Usuarios
{
  public function __construct(
    public int     $id,
    public ?string $nome,
    public ?string $email,
    public string  $senha,
    public string  $data_criacao,
    public int     $admin,
    public ?string $deleted_at = null,  // NOVO: soft delete
  ) {}

  /** @param array<string, mixed> $row */
  public static function fromRow(array $row): self
  {
    return new self(
      id:   (int) $row['id'],
      nome: (string) ($row['nome'] ?? ''),
      // CORREÇÃO: o original usava $row['usuario_id'] (bug) e $row['data'] (inexistente)
      email: (string) ($row['email'] ?? ''),
      senha: (string) $row['senha'],
      data_criacao: !empty($row['data_criacao'])
        ? (new \DateTime($row['data_criacao']))
          ->setTimezone(new \DateTimeZone('America/Sao_Paulo'))
          ->format('d/m/Y H:i:s')
        : '',
      admin: (int) ($row['admin'] ?? 0),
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
