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
            <th>Task</th>
            <th>isDone</th>
            <th>Criada em</th>
            <th>Data de Alteração</th>
            <th>Ações</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($tasks as $task): ?>
            <tr>
                <td><?= (int) $task->id ?></td>
                <td class="nome_da_viacao"><?= htmlspecialchars($task->title, ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= $task->isDone ? 'Ativa' : 'Inativa' ?></td>
                <td><?= htmlspecialchars($task->createdAt, ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($task->updatedAt ?? '', ENT_QUOTES, 'UTF-8') ?></td>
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
