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
    <title class="title"><?= htmlspecialchars($title ?? 'Viações', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="styles/app_viacoes.css">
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
            <div class="btn-redirect">
                <a href="/tasks" style=" color:white;text-decoration: none;">Task</a>
            </div>
            <div class="btn-redirect">
                <a href="/tasks/create" style=" color:white;text-decoration: none;">Adicionar task</a>
            </div>
            <div class="btn-redirect">
                <a href="/viacoes" style=" color:white;text-decoration: none;">Index Viações</a>
            </div>
            <div class="btn-redirect">
                <a href="/viacoes/historico" style=" color:white;text-decoration: none;">Historico(CRUD)</a>
            </div>
            <div class="btn-redirect">
                <a href="/logs" style=" color:white;text-decoration: none;">Historico(Join)
                </a>
            </div>
            <div class="btn-redirect">
                <a href="/home" style=" color:white;text-decoration: none;">Home QP</a>
            </div>
            <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
                <div class="btn-redirect">
                    <a href="/viacoes/create" style=" color:white;text-decoration: none;">Nova Viação</a>
                </div>
                <div class="btn-redirect">
                    <a href="/rebaixar-acesso" style=" color:white;text-decoration: none;" class="btn-danger">Sair do
                        Modo Admin</a>
                </div>
            <?php endif; ?>
            <div class="btn-redirect">
                <a href="/virar-admin" style="color: yellow;">Virar Admin</a>
            </div>
            <div class="btn-redirect">
                <a href="/rebaixar-acesso" style="color: slategrey;">Virar Usuario Comum</a>
            </div>
        </nav>
    </div>
</footer>
</html>
