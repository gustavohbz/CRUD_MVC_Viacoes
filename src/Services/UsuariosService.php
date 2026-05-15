<?php

namespace App\Services;

use PDO;

class UsuariosService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function login(string $email, string $senha): bool
    {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios_table WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        // Verifica se usuário existe e se a senha (hash) bate
        if ($user && password_verify($senha, $user['senha'])) {
            if (session_status() === PHP_SESSION_NONE) session_start();

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nome'] = $user['nome'];
            $_SESSION['user_nivel'] = (int)$user['nivel']; // O "pulo do gato" está aqui

            return true;
        }
        return false;
    }
}