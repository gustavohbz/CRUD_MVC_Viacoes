<?php

declare(strict_types=1);

?>
<div class="title">
<h1>
    Histórico de Viações
</h1>
</div>
<body>
<table>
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
            <td colspan="4">Nenhum histórico encontrado.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($historico as $h): ?>
            <?php
            $classe = '';
            if ($h['acao'] == 'Criada') $classe = 'ativo'; //comparação de igualdade e retorna t ou f
            if ($h['acao'] == 'Deletado') $classe = 'botao-delete2';
            if ($h['acao'] == 'Editado') $classe = 'botao-editar2';
            ?>
            <tr>
                <td class="tdindex"><?= $h['id'] ?></td>
                <td class="tdindex"><?= $h['nome'] ?></td>
                <td class="tdindex">
                    <span class="status-badge <?= $classe ?>"><?= $h['acao'] ?>
                    </span>
                </td>
                <td class="tdindex"><?= date('d/m/Y H:i',strtotime($h['data'])) ?></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>
</body>
<script src="/script/script.js"></script>