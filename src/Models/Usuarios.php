<?php


declare(strict_types=1);

namespace App\Models;
// Namespace para o Model

class Usuarios
{
    /** Construtor com os campos ja normalizados. */
    /**aqui que eu denomino quais variaveis serão azuis**/
    public function __construct(
        public int     $id,
        public ?string $nome,
        public ?string $email,
        public string  $senha,
        public string  $data_criacao,
        public int     $admin,
    )
    {
    }

    /** @param array<string, mixed> $row Mapeia uma linha do PDO para Task. */
    public static function fromRow(array $row): self
    {
        return new self(
            id: (int)$row['id'],
            nome: (string)$row['nome'],
            email: $row['usuario_id'] !== null ? (int)$row['usuario_id'] : null,
            senha: (string)$row['senha'],
            data_criacao: (new \DateTime($row['data']))->setTimezone(new \DateTimeZone('America/Sao_Paulo'))->format('d/m/Y H:i:s'),
            admin: (int)$row['admin'],
        );
    }

}