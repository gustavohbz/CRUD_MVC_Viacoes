<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\CoffeeBrandService;

final class HomeController
{
private CoffeeBrandService $viacoes;

public function __construct(?CoffeeBrandService $viacoes = null)
{
$this->viacoes = $viacoes ?? new CoffeeBrandService();
}

public function index(): void
{
try {
// busca dados
$viacoesAtivas = $this->viacoes->allAtivas();
$erroConexao = false;

// chama view direto (sem View class)
require __DIR__ . '/../views/viacoes/home/home.php';

} catch (\Throwable $e) {

// fallback caso dê erro no banco
$viacoesAtivas = [];
$erroConexao = true;

require __DIR__ . '/../views/viacoes/home/home.php';
}
}
}