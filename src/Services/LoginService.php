<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Login; // Seu Model de Login

class LoginService
{
    private $loginModel;

    public function __construct() {
        $this->loginModel = new \App\Models\Login(); // Isso está correto.
    }

    public function validarAcesso(string $email, string $senha): ?array
    {
        // Busca o usuário através do Model
        $usuario = $this->loginModel->buscarUsuarioPorEmail($email);

        // O coração da segurança: password_verify
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            return $usuario;
        }

        return null;
    }
}