<?php

declare(strict_types=1);

use App\Models\Viacao;

/** @var list<Viacao> $brands */

?>
<h1 class="title">
    Histórico de Viações
</h1>

<table border="1">
    <thead>
    <tr>
        <th>ID</th>
        <th>Viação</th>
        <th>Ação</th>
        <th>Data</th>
    </tr>
    </thead>

    <tbody>
    <?php if (empty($historico)): ?>
        <tr>
            <td colspan="6">Nenhum histórico encontrado.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($historico as $h): ?>
            <tr>
                <td><?= $h['id'] ?></td>
                <td><?= $h['nome'] ?></td>
                <td><?= $h['acao'] ?></td>
                <td><?= $h['data'] ?></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>