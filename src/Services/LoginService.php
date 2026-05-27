<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Login; // Seu Model de Login

class LoginService
{
    private $loginModel;

    public function __construct() {
        $this->loginModel = new Login();
    }

    public function validarAcesso(string $email, string $senha): ?array
    {
        // Busca o usuário através do Model
        $usuario = $this->loginModel->buscarUsuarioPorEmail($email);

        // segurança
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            return $usuario;
        }

        return null;
    }
}