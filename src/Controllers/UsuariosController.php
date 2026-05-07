<?php


declare(strict_types=1);

namespace App\Controllers;
// Isso diz ao PHP onde a classe "mora"

use App\Models\Usuarios;

// Importa o seu Model novo
use App\Services\UsuariosService;
use Exception;

class UsuariosController
{
    private UsuariosService $logger;

    public function __construct(?Usuarios $logger = null)
    {
        // Certifique-se que getPdo() está acessível globalmente ou use o namespace dele
        $this->logger = $logger ?? new Usuarios(getPdo());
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