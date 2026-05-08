<?php

declare(strict_types=1);

namespace App\Models; // Namespace para o Model

class RegistroAtividade
{
    /** Construtor com os campos ja normalizados. */
    /**aqui que eu denomino quais variaveis serão azuis**/
    public function __construct(
        public int $id,
        public int $registroId,
        public ?int $usuarioId,//adicionei para que ele não receba nulo,já que é necessário para integridade
        public string $tabela,
        public string $acao,
        public ?string $detalhes,
        public string $data,
        public ?string $nomeUsuario = null //aqui ficou um campo novo para o sevice ver
    ) {
    }
    /** @param array<string, mixed> $row Mapeia uma linha do PDO para Task. */
    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            registroId: (int) $row['registro_id'],
            usuarioId: $row['usuario_id'] !== null ? (int) $row['usuario_id'] : null,
            tabela: (string) $row['tabela'],
            acao: (string) $row['acao'],
            detalhes: $row['detalhes'] !== null ? (string) $row['detalhes'] : null,
            data: (new \DateTime($row['data']))->setTimezone(new \DateTimeZone('America/Sao_Paulo'))->format('d/m/Y H:i:s'),
        );
    }

}