<?php

namespace App\Controllers;

use App\Services\UsuariosService;

class UsuariosController
{
    private UsuariosService $service;

    // Ajustamos para o service ser opcional no construtor
    public function __construct()
    {
        // Tente usar a função que o seu projeto usa para pegar o PDO
        $pdo = \getPdo();
        $this->service = new \App\Services\UsuariosService($pdo);
    }

    /**
     * Processa o formulário de login (POST /login)
     */
    public function login(): void
    {
        $email = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';

        if ($this->service->login($email, $senha)) {
            header('Location: /viacoes');
        } else {
            // Se falhar, volta para o login com um aviso
            header('Location: /login?erro=1');
        }
        exit;
    }

    /**
     * Altera o nível do admin para comum (GET /rebaixar-acesso)
     */
    public function rebaixar(): void
    {
        $this->service->rebaixarParaComum();
        header('Location: /viacoes');
        exit;
    }
    public function promover(): void
    {
        $this->service->virarAdmin();
        header('Location: /viacoes');
        exit;
    }
}