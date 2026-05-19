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
        <nav class="container-organizacao">

            <div class="quadro-organização">
                <div class="title-do-quadro">
                    <a style="margin-bottom: 14px;">Tasks App Main</a>
                </div>
                <div class="btn-redirect">
                    <a href="/tasks" style=" color:white;text-decoration: none;">Task</a>
                </div>
                <div class="btn-redirect">
                    <a href="/tasks/create" style=" color:white;text-decoration: none;">Adicionar task</a>
                </div>
            </div>

            <div class="quadro-organização">
                <div class="title-do-quadro">
                    <a>Tabela Viações App</a>
                </div>
                <div class="btn-redirect">
                    <a href="/viacoes" style=" color:white;text-decoration: none;">Tabela Home</a>
                </div>

            </div>
            <div class="quadro-organização">
                <div class="title-do-quadro">
                    <a>Históricos</a>
                </div>
                <div class="btn-redirect">
                    <a href="/viacoes/historico" style=" color:white;text-decoration: none;">Historico(Simples)</a>
                </div>
                <div class="btn-redirect">
                    <a href="/logs" style=" color:white;text-decoration: none;">Histórico(Join)
                    </a>
                </div>
            </div>

            <div class="quadro-organização">
                <a class="title-do-quadro">Redirecionamento à Página QP</a>
                <div class="btn-redirect">
                    <a href="/home" style=" color:white;text-decoration: none;">Home QP</a>
                </div>
            </div>
            <div class="quadro-organização">
                <!--
                <div class="btn-redirect">
                    <a href="/virar-admin" style="color: yellow;">Admin</a>
                </div>
                !-->
                <div class="btn-redirect">
                    <a href="/login" style="color: white; text-decoration: none" >Login </a>
                </div>
                <!--
                <div class="btn-redirect">
                    <a href="/rebaixar-acesso" style="color: slategrey;">Usuario Comum</a>
                </div>
                 !-->
            </div>
                <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
            <div class="quadro-organização">

                <a>Quadro de Admin</a>
                    <div class="btn-redirect">
                        <a href="/viacoes/create" style=" color:white;text-decoration: none;">Nova Viação</a>
                    </div>
                    <div class="btn-redirect">
                        <a href="/logout" style=" color:white;text-decoration: none;" class="btn-danger">Sair
                            do
                            Modo Admin</a>
                    </div>
            </div>
            <div class="quadro-organização">
                    <div  class="btn-redirect">
                        <a href="/viacoes/historico/exportar" style="margin-bottom: 15px; color:white;text-decoration: none;">
                            Exportar para CSV
                        </a>
                    </div>
            </div>
                <?php endif; ?>
        </nav>
    </div>
</footer>
</html>

