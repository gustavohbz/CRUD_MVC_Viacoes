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
    <link rel="stylesheet" href="/styles/app_viacoes.css">
    <!--Files com src/... não funcionam, pois prcisam estar em public para serem acessados !-->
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

<footer>                                    <!-- realizei um novo footer para organizar melhor as páginas, e facilitar a navegação entre elas, além de colocar um redirecionamento para a página home do QP, e um redirecionamento para a tabela de usuários, e um redirecionamento para o histórico de logs, e um redirecionamento para a criação de uma nova viação, e um redirecionamento para exportar o histórico de logs em CSV, esses dois últimos apenas para administradores.-->
  <div class="container-do-nav">
    <nav class="container-organizacao">

      <div class="quadro-organização">
        <div class="title-do-quadro">
          <a>Tabela Viações App</a>
        </div>

        <div class="btn-redirect">
          <a href="/viacoes" style="color:white;text-decoration:none;">
            Tabela Home
          </a>
        </div>
      </div>

      <div class="quadro-organização">
        <div class="title-do-quadro">
          <a>Tabela Usuários</a>
        </div>

        <div class="btn-redirect">
          <a href="/usuarios" style="color:white;text-decoration:none;">
            Tabela Usuários
          </a>
        </div>
      </div>

      <div class="quadro-organização">
        <div class="title-do-quadro">
          <a>Históricos</a>
        </div>

        <div class="btn-redirect">
          <a href="/logs" style="color:white;text-decoration:none;">
            Histórico
          </a>
        </div>
      </div>

      <div class="quadro-organização">
        <div class="title-do-quadro">
          <a>Redirecionamento à Página QP</a>
        </div>

        <div class="btn-redirect">
          <a href="/home" style="color:white;text-decoration:none;">
            Home QP
          </a>
        </div>
      </div>

      <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
        <div class="quadro-organização">
          <div class="title-do-quadro">
            <a>Ferramentas</a>
          </div>

          <div class="btn-redirect">
            <a href="/viacoes/historico/exportar"
               style="margin-bottom:15px;color:white;text-decoration:none;">
              Exportar CSV
            </a>
          <div/>

          <div class="btn-redirect">
            <a href="/viacoes/create"
               style="color:white;text-decoration:none;">
              Criar Viação
            </a>
          </div>
        </div>
      <?php endif; ?>

    </nav>
  </div>
</footer>

