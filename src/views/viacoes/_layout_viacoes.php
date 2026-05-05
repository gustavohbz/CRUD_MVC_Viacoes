<?php

declare(strict_types=1);

use App\Core\View;

/** @var string $content */
/** @var string|null $title */

$flash = View::pullFlash();
?>
<!doctype html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Viações', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/app_viacoes.css">
    <!--files com src/... nao funcionam pois prcisam estar em public para serem acessados !-->
</head>
<body>

<?php if ($flash !== null): ?>
    <div class="flash">
        <div class="flash__box flash__box--<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
            <strong><?= htmlspecialchars(strtoupper($flash['type']), ENT_QUOTES, 'UTF-8') ?>:</strong>
            <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    </div>
<?php endif; ?>

<main>
    <?= $content ?>
</main>
</body>
<footer>
    <div class="container-do-nav">
    <nav>
        <a href="/tasks">Task</a>
        | <a href="/tasks/create">Adicionar task</a>
        | <a href="/viacoes">Index Viações</a>
        | <a href="/viacoes/create">Nova Viação</a>
        | <a href="/viacoes/historico">Historico</a>
        | <a href="/home">Home QP</a>
    </nav>
    </div>
</footer>
</html>
