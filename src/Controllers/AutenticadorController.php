<?php

namespace App\Controllers;

use App\Services\LoginService; // Importe o Service correto

class AutenticadorController
{
    private $loginService;

    public function __construct()
    {
        // A instância deve ser criada aqui dentro
        $this->loginService = new LoginService();
    }

    public function autenticador()
    {
        // Pega a URL atual da requisição
        $uri = $_SERVER['REQUEST_URI'] ?? '';

        // Se a URL contiver 'usuario-nao-cadastrado', a variável vira true
        $precisaLogarAviso = str_contains($uri, 'usuario-nao-cadastrado');

        // Carrega a view. A variável $precisaLogarAviso vai junto para o login.php
        require_once __DIR__ . '/../views/login/login.php';
    }

    public function login()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Agora chamamos o SERVICE que você criou
        // O Service é quem deve falar com o Model/Banco
        $user = $this->loginService->validarAcesso($email, $password);

        if ($user) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome'];
            $_SESSION['user_nivel'] = (int) $user['admin'];
            header("Location: /viacoes");
            exit;
        }

        header("Location: /login?error=1");
        exit;
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Limpa todas as variáveis de sessão
        $_SESSION = [];

        // Destrói a sessão no servidor
        session_destroy();

        // Redireciona para o login com uma mensagem de sucesso (opcional)
        header("Location: /viacoes");
        exit;
    }
}