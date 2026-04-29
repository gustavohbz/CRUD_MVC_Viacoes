<?php

declare(strict_types=1);

use App\Models\Viacao;

/** @var list<Viacao> $brands */

?>

<h1>Viações</h1>

<?php if (count($brands) === 0): ?>
    <p>Nenhuma viação cadastrada.</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
        <tr>
            <th>ID</th>
            <th>Nome da Viação</th>
            <th>Logo</th>
            <th>Cidade de Criação</th>
            <th>URL</th>
            <th>Status</th>
            <th>Data de Alteração</th>
            <th>Criada em</th>
            <th>Ações</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($brands as $brand): ?>
            <tr>
                <td><?= (int) $brand->id ?></td>
                <td class="nome_da_viacao"><?= htmlspecialchars($brand->nome, ENT_QUOTES, 'UTF-8') ?></td>
                <td class="logo">loguinhos</td>
                <td><?= htmlspecialchars($brand->cidade, ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($brand->url, ENT_QUOTES, 'UTF-8') ?></td>

                <td>
                    <?= $brand->status ? 'Ativa' : 'Inativa' ?>
                </td>

                <td><?= htmlspecialchars($brand->data_de_alteracao ?? 'ble', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($brand->data_criacao ?? 'ble', ENT_QUOTES, 'UTF-8') ?></td>

                <td>
                    <span class="actions">
                        <a href="/viacoes/<?= (int) $brand->id ?>/edit">Editar</a>
                        <form method="post" action="/viacoes/<?= (int) $brand->id ?>/delete" style="display:inline;" onsubmit="return confirm('Remover esta marca?');">
                            <button type="submit">Excluir</button>
                        </form>
                    </span>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<div class="container-redirects">
    <div class="botao-redirect">
        <p><a href="/viacoes/create">Adicionar Viações</a></p>
    </div>
</div>