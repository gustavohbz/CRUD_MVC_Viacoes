<?php
declare(strict_types=1);

/** @var list<\App\Models\RegistroAtividade> $historico */
/** @var bool $erro */
/** @var string|null $mensagemErro */
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Histórico de Atividades</title>
    <link rel="stylesheet" href="/app_viacoes.css">
</head>
<body>

<main class="container">
    <h1>Histórico de Alterações</h1>

    <?php if ($erro): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($mensagemErro ?? 'Erro ao carregar o histórico.') ?>
        </div>
    <?php elseif (empty($historico)): ?>
        <p>Nenhum registro encontrado para este item.</p>
    <?php else: ?>
        <table class="table-logs">
            <thead>
            <tr>
                <th>Data/Hora</th>
                <th>Registro</th>
                <th>Usuário</th>
                <th>Tabela</th>
                <th>Ação</th>
                <th>Detalhes</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($historico as $log): ?>
                <tr>
                    <td><?= date('d/m/Y H:i', strtotime($log->data)) ?></td>
                    <td> <?= $log->id ?></td>
                    <td>ID: <?= $log->usuarioId ?></td>
                    <td> <?= $log->tabela ?></td>
                    <td><strong><?= htmlspecialchars($log->acao) ?></strong></td>
                    <td><?= htmlspecialchars($log->detalhes?? '') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div style="margin-top: 20px;">
        <a href="../viacoes" class="btn">Voltar para Home</a>
    </div>
</main>

</body>
</html>