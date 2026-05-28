<?php

declare(strict_types=1);

use App\Models\Usuario;

/** @var list<Usuario> $users */

?>

  <div class="title">
    <div class="img-qp">
      <img src="/media/logo_nova_grande.png">
    </div>
  </div>

<?php if (count($users) === 0): ?>
  <div class="container">
    <p>Nenhum usuário cadastrado.</p>
  </div>
<?php else: ?>

  <br>

  <?php if (isset($_SESSION['usuario_id'])): ?>

    <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
      <div style="background: gold; color: black; padding: 10px; text-align: center;">
        <strong>MODO ADMINISTRADOR ATIVO</strong>
      </div>
    <?php endif; ?>

    <div style="text-align: right; margin-bottom: 10px; padding: 10px;">

        <span>
            Olá, <?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário') ?>.
        </span>

      <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
        <span>Você tem permissão de administrador.</span>
      <?php else: ?>
        <span>Você está logado como usuário comum.</span>
      <?php endif; ?>

      <div class="container-do-header">
        <a href="/logout"
           style="color:red; margin-left:15px; text-decoration:none; font-weight:bold;">
          Sair / Logout
        </a>
      </div>

    </div>

  <?php else: ?>

    <div class="title-do-quadro"
         style="text-align:right; margin-bottom:10px; padding:10px;">

      <div class="title-do-quadro"
           style="background:#0e2240; color:white; padding:15px;
             border-radius:5px; border:1px solid; display:inline-block;">

            <span>
                Olá! Para acessar as funções do sistema,
                <a href="/login"
                   style="font-weight:bold; color:white; text-decoration:underline;">
                    clique aqui
                </a>
                para fazer login.
            </span>

      </div>
    </div>

  <?php endif; ?>

  <div class="container-content">

    <?php if (isset($_SESSION['user_nivel']) && in_array($_SESSION['user_nivel'], [0, 1])): ?>

      <table>

        <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Email</th>
          <th>Nível</th>
          <th>Data de Criação</th>
          <th>Ações</th>
        </tr>
        </thead>

        <tbody>

        <?php foreach ($users as $user): ?>

          <tr>

            <td><?= (int)$user->id ?></td>

            <td>
              <?= htmlspecialchars($user->nome, ENT_QUOTES, 'UTF-8') ?>
            </td>

            <td>
              <?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?>
            </td>

            <td>
              <?= (int)$user->nivel === 1 ? 'Administrador' : 'Usuário' ?>
            </td>

            <td>
              <?= htmlspecialchars($user->data_criacao ?? 'N/A', ENT_QUOTES, 'UTF-8') ?>
            </td>

            <td>

              <div class="div-btn"
                   style="gap:5px; display:flex; align-items:center;">

                <?php if (isset($_SESSION['user_nivel']) && in_array($_SESSION['user_nivel'], [0, 1])): ?>

                  <a href="/usuarios/<?= (int)$user->id ?>/edit"
                     class="botao-editar"
                     style="padding:5px 10px; font-size:14px; width:100px;">

                    Editar

                  </a>

                <?php endif; ?>

                <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>

                  <form method="post"
                        action="/usuarios/<?= (int)$user->id ?>/delete"
                        style="display:inline;"
                        onsubmit="return confirm('Excluir esse usuário?');">

                    <button type="submit"
                            class="botao-delete-exclusao"
                            style="padding:5px 10px; font-size:14px;
                                            cursor:pointer; width:100px;">

                      Excluir

                    </button>

                  </form>

                <?php endif; ?>

              </div>

            </td>

          </tr>

        <?php endforeach; ?>

        </tbody>

      </table>

    <?php endif; ?>

  </div>

<?php endif; ?>
