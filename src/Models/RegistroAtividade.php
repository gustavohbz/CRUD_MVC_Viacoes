<?php

declare(strict_types=1);

namespace App\Models;

class RegistroAtividade
{
    /** Construtor com Promotion de Propriedades (PHP 8+) */
    public function __construct(
        public int $id,
        public int $registroId,
        public ?int $usuarioId,
        public string $tabela,
        public string $acao,
        public string $data,
        public ?string $nome_viacoes = null,
        public ?string $detalhes = null,
        public ?string $nomeUsuario = null
    ) {
    }

    /** @param array<string, mixed> $row Mapeia uma linha do PDO para o objeto. */
    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            registroId: (int) $row['registro_id'],
            usuarioId: $row['usuario_id'] !== null ? (int) $row['usuario_id'] : null,
            tabela: (string) $row['tabela'],
            acao: (string) $row['acao'],
            data: (new \DateTime($row['data_hora']))
                ->setTimezone(new \DateTimeZone('America/Sao_Paulo'))
                ->format('d/m/Y H:i:s'),
            nome_viacoes: $row['nome_viacao'] ?? '-',
            detalhes: $row['detalhes'] !== null ? (string) $row['detalhes'] : null,
            nomeUsuario: $row['nome_usuario'] ?? "Sistema",
        );
    }
}