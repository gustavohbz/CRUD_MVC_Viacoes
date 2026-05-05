<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\ViacaoService;

final class HomeController
{
private ViacaoService $viacoes;

public function __construct(?ViacaoService $viacoes = null)
{
$this->viacoes = $viacoes ?? new ViacaoService();
}

public function index(): void
{
try {
// busca dados
$viacoesAtivas = $this->viacoes->allAtivas();
$erroConexao = false;

// chama view direto (sem View class)
require __DIR__ . '/../views/viacoes/home/index.php';

} catch (\Throwable $e) {

// fallback caso dê erro no banco
$viacoesAtivas = [];
$erroConexao = true;

require __DIR__ . '/../views/viacoes/home/index.php';
}
}
}