<?php

namespace App\Models;

use PDO;

class Login
{
    private $db;

    public function __construct()
    {

        $this->db = getPdo();
    }

    public function buscarUsuarioPorEmail(string $email)
    {
        $sql = "SELECT id, nome, senha, admin  FROM usuarios WHERE email = :email";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':email', $email);//bindvalue= puxa um valor especifico para o placeholder
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}