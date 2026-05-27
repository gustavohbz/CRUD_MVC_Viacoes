<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\RegistroAtividade;
use App\Services\RegistroAtividadeService;


class RegistroAtividadeController
{
    private RegistroAtividadeService $logger;

    public function __construct(?RegistroAtividade $logger = null)
    {
        $this->logger = $logger ?? new RegistroAtividadeService(getPdo());
    }

    public function index(): void
    {
        try {
            $historico = $this->logger->all();
            $erro = false;

            require __DIR__ . '/../views/logs/index.php';
        } catch (\Throwable $e) {
            $historico = [];
            $erro = true;
            $mensagemErro = $e->getMessage();
            require __DIR__ . '/../views/logs/index.php';
        }
    }
}