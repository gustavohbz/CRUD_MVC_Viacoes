<?php
declare(strict_types=1);

use App\Models\Viacao;

/** @var list<Viacao> $viacoes */
/** @var bool $erro */
/** @var string|null $mensagemErro */
/** @var int $pagina */
/** @var bool $temMaisPaginas */

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Index Viações</title>

  <div class="title">
    <div class="img-qp">
      <img src="/media/logo_nova_grande.png" alt="Logo">
    </div>
  </div>

  <link rel="stylesheet" href="/styles/app_viacoes.css">
</head>

<body>

<main class="container-content">

  <?php if (isset($_SESSION['usuario_id'])): ?>

    <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
      <div style="background: gold; color: black; padding: 10px; text-align: center;">
        <strong>MODO ADMINISTRADOR ATIVO</strong>
      </div>
    <?php endif; ?>

    <div style="text-align: right; margin-bottom: 10px; padding: 10px;">

            <span>
                Olá,
                <?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário') ?>.
            </span>

      <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
        <span>Você tem permissão de administrador.</span>
      <?php else: ?>
        <span>Você está logado como usuário comum.</span>
      <?php endif; ?>

      <div class="container-do-header">
        <a href="/logout"
           style="color: red; margin-left: 15px; text-decoration: none; font-weight: bold;">
          Sair / Logout
        </a>
      </div>

    </div>

  <?php else: ?>

    <div class="title" style="text-align: right;">
      <div class="title-do-quadro"
           style="background: #0e2240;
                        color: white;
                        padding: 15px;
                        border-radius: 5px;
                        border: 1px solid;
                        display: inline-block;">

                <span>
                    Olá! Para acessar as funções do sistema,
                    por favor,
                    <a href="/login"
                       style="font-weight: bold;
                              color: white;
                              text-decoration: underline;">
                        clique aqui
                    </a>
                    para fazer login.
                </span>

      </div>
    </div>

  <?php endif; ?>

  <div class="title-do-quadro">
    <h1>Listagem de Viações</h1>
  </div>

  <!-- FILTROS -->

  <div class="formulario"
       style="margin-bottom: 20px;">

    <form method="GET"
          style="display: flex;
                     gap: 10px;
                     flex-wrap: wrap;
                     align-items: center;">

      <input
        type="text"
        name="busca"
        placeholder="Buscar viação"
        value="<?= htmlspecialchars($_GET['busca'] ?? '') ?>"
        style="padding: 8px;"
      >

      <select name="status" style="padding: 8px;">
        <option value="">Todos Status</option>

        <option value="1"
          <?= ($_GET['status'] ?? '') === '1' ? 'selected' : '' ?>>
          Ativos
        </option>

        <option value="0"
          <?= ($_GET['status'] ?? '') === '0' ? 'selected' : '' ?>>
          Inativos
        </option>
      </select>

      <select name="deletados" style="padding: 8px;">
        <option value="">Ocultar deletados</option>

        <option value="1"
          <?= ($_GET['deletados'] ?? '') === '1' ? 'selected' : '' ?>>
          Mostrar deletados
        </option>
      </select>

      <button type="submit"
              class="botao-enviar">
        Filtrar
      </button>

    </form>

  </div>

  <?php if ($erro): ?>

    <div class="alert alert-danger">
      <?= htmlspecialchars($mensagemErro ?? 'Erro ao carregar viações.') ?>
    </div>

  <?php elseif (empty($viacoes)): ?>

    <p style="text-align: center; padding: 20px;">
      Nenhuma viação encontrada.
    </p>

  <?php else: ?>

    <div class="container-content">

      <table class="table-logs">

        <thead>
        <tr>
          <th>ID</th>
          <th>Logo</th>
          <th>Nome</th>
          <th>Cidade</th>
          <th>Status</th>
          <th>Data Criação</th>
          <th>Data Alteração</th>
          <th>Deleted At</th>
          <th>Ações</th>
        </tr>
        </thead>

        <tbody>

        <?php foreach ($viacoes as $v): ?>

          <?php
          $classeStatus = $v->status
            ? 'ativo'
            : 'botao-delete2';
          ?>

          <tr>

            <td class="tdindex">
              <?= $v->id ?>
            </td>

            <td class="tdindex">

              <?php
              $logo = !empty($v->logo)
                ? "/uploads/" . $v->logo
                : "/uploads/default.png";
              ?>

              <img src="<?= $logo ?>"
                   alt="<?= htmlspecialchars($v->nome) ?>"
                   width="80">

            </td>

            <td class="tdindex">
              <?= htmlspecialchars($v->nome) ?>
            </td>

            <td class="tdindex">
              <?= htmlspecialchars($v->cidade) ?>
            </td>

            <td class="tdindex">

              <?php if ($v->status): ?>

                <span class="status-badge ativo">
                                    ATIVA
                                </span>

              <?php else: ?>

                <span class="status-badge botao-delete2">
                                    INATIVA
                                </span>

              <?php endif; ?>

            </td>

            <td class="tdindex">
              <?= htmlspecialchars($v->data_criacao ?? '-') ?>
            </td>

            <td class="tdindex">
              <?= htmlspecialchars($v->data_de_alteracao ?? '-') ?>
            </td>

            <td class="tdindex">

              <?php if ($v->deletado()): ?>

                <span class="status-badge botao-delete2">
                                    <?= htmlspecialchars($v->deleted_at ?? '') ?>
                                </span>

              <?php else: ?>

                <span class="status-badge ativo">
                                    ATIVO
                                </span>

              <?php endif; ?>

            </td>

            <td class="tdindex">

              <div style="display: flex;
                                        flex-direction: column;
                                        gap: 8px;">

                <!-- VISUALIZAR -->

                <a href="/viacoes/<?= $v->id ?>"
                   class="botao-editar2"
                   style="text-decoration: none;
                                          padding: 5px;
                                          text-align: center;">
                  Visualizar
                </a>

                <!-- EDITAR -->

                <?php if (!$v->deletado()): ?>

                  <a href="/viacoes/<?= $v->id ?>/edit"
                     class="botao-editar2"
                     style="text-decoration: none;
                                              padding: 5px;
                                              text-align: center;">

                    Editar

                  </a>

                <?php endif; ?>

                <!-- SOFT DELETE -->

                <?php if (!$v->deletado()): ?>

                  <form method="POST"
                        action="/viacoes/<?= $v->id ?>/delete">

                    <button type="submit"
                            class="botao-delete2"
                            style="width: 100%;"
                            onclick="return confirm('Deseja realmente excluir essa viação?')">

                      Excluir

                    </button>

                  </form>

                <?php endif; ?>

                <!-- RESTAURAR -->

                <?php if ($v->deletado()): ?>

                  <form method="POST"
                        action="/viacoes/<?= $v->id ?>/restore">

                    <button type="submit"
                            class="ativo"
                            style="width: 100%;
                                                       border: none;
                                                       padding: 8px;
                                                       cursor: pointer;"
                            onclick="return confirm('Deseja restaurar essa viação?')">

                      Restaurar

                    </button>

                  </form>

                <?php endif; ?>

              </div>

            </td>

          </tr>

        <?php endforeach; ?>

        </tbody>

      </table>

    </div>

  <?php endif; ?>

  <!-- PAGINAÇÃO -->

  <div style="display: flex;
                justify-content: center;
                gap: 15px;
                margin-top: 30px;">

    <?php if ($pagina > 1): ?>

      <a href="?page=<?= $pagina - 1 ?>"
         class="btn-redirect">

        ← Página anterior

      </a>

    <?php endif; ?>

    <span style="color: white;
                     font-weight: bold;
                     align-self: center;">

            Página <?= $pagina ?>

        </span>

    <?php if ($temMaisPaginas): ?>

      <a href="?page=<?= $pagina + 1 ?>"
         class="btn-redirect">

        Próxima página →

      </a>

    <?php endif; ?>

  </div>

</main>

<footer>

  <div class="container-do-nav">

    <nav>

      <div class="btn-redirect">
        <a href="/viacoes"
           style="color:white;text-decoration:none;">

          Index Viações

        </a>
      </div>

      <div class="btn-redirect">
        <a href="/logs"
           style="color:white;text-decoration:none;">

          Histórico(Join)

        </a>
      </div>

      <div class="btn-redirect">
        <a href="/home"
           style="color:white;text-decoration:none;">

          Home QP

        </a>
      </div>

      <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>

        <div class="btn-redirect">

          <a href="/viacoes/create"
             style="color:white;text-decoration:none;">

            Nova Viação

          </a>

        </div>

        <div class="btn-redirect">

          <a href="/usuarios"
             style="color:white;text-decoration:none;">

            Usuários

          </a>

        </div>

        <div class="btn-redirect">

          <a href="/viacoes/historico/exportar"
             style="color:white;text-decoration:none;">

            Exportar CSV

          </a>

        </div>

      <?php endif; ?>

    </nav>

  </div>

</footer>

</body>
</html>
