<?php

declare(strict_types=1);

use App\Models\Task;

/** @var list<Task> $tasks */

?>

<h1>Controle de Viações</h1>

<?php if (count($tasks) === 0): ?>
    <p>Nenhuma Viação Encontrada.Adicione Agora!</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
        <tr>
            <th>ID</th>
            <th>Logo</th>
            <th>Nome da Viação</th>
            <th>Cidade de Criação</th>
            <th>URL</th>
            <th>Status</th>
            <th>Criada em</th>
            <th>Data de Alteração</th>
            <th>Ações</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($coffe_brands as $coffe): ?>
            <tr>
                <td><?= (int) $task->id ?></td>
                <td class="logo"></td>
                <td class="nome_da_viacao"><?= htmlspecialchars($task->nome, ENT_QUOTES, 'UTF-8') ?></td>
                <td>Cidade de Criação</td>
                <td>URL</td>
                <td><?= $task->isDone ? 'Ativa' : 'Inativa' ?></td>
                <td><?= htmlspecialchars($task->data_criacao, ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($task->data_de_alteracao ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <span class="actions">
                        <a href="/tasks/<?= (int) $task->id ?>/edit">Editar</a>

                        <form method="post" action="/tasks/<?= (int) $task->id ?>/delete" onsubmit="return confirm('Remover esta task?');">
                            <button type="submit">Excluir</button>
                        </form>
                    </span>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<div class="container-dos-redirects">
    <div class="botao-redirect">
        <p><a href="/tasks/create">Adicionar Viações</a></p>
    </div>
    <div class="botao-redirect">
        <p><a href="http://localhost:8080/historico.php">Histórico de Alterações</a></p>
    </div>
    <div class="botao-redirect">
        <p><a href="http://localhost:8080/landing/index2.php">Página da QueroPassagem</a></p>
    </div>
</div>
