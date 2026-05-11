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
        public ?string $nome_viacoes = null, // Agora como argumento opcional correto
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
            // A PONTE: Buscamos da linha do banco e passamos para o objeto azul
            nome_viacoes: $row['nome_viacoes'] ?? '-',
            detalhes: $row['detalhes'] !== null ? (string) $row['detalhes'] : null,
            // Formatando a data para o padrão brasileiro
            data: (new \DateTime($row['data']))
                ->setTimezone(new \DateTimeZone('America/Sao_Paulo'))
                ->format('d/m/Y H:i:s'),
        );
    }
}