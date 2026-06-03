<?php

declare(strict_types=1);

use App\Models\Usuario;

/** @var Usuario $user */
/** @var list<string> $errors */

?>
<link rel="stylesheet" href="/styles/app_viacoes.css">

<div class="title">
  <div class="img-qp">
    <img src="/media/logo_nova_grande.png" alt="Logo">
  </div>
</div>

<?php if (isset($_SESSION['usuario_id'])): ?>

  <?php if (isset($_SESSION['user_nivel']) && (int)$_SESSION['user_nivel'] === 1): ?>
    <div style="background: gold; color: black; padding: 10px; text-align: center; width: 100%; font-weight: bold; margin-bottom: 10px;">
      MODO ADMINISTRADOR ATIVO
    </div>
  <?php endif; ?>

  <div style="text-align: right; margin-bottom: 10px; padding: 10px; color: white;">
    <span>Olá, <?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário', ENT_QUOTES, 'UTF-8') ?>.</span>

    <?php if (isset($_SESSION['user_nivel']) && (int)$_SESSION['user_nivel'] === 1): ?>
      <span>Você tem permissão de administrador.</span>
    <?php else: ?>
      <span>Você está logado como usuário comum.</span>
    <?php endif; ?>

    <div class="container-do-header" style="display: inline-block;">
      <a href="/logout" style="color: red; margin-left: 15px; text-decoration: none; font-weight: bold;">Sair / Logout</a>
    </div>
  </div>

<?php else: ?>
  <div style="text-align: right; margin-bottom: 10px; padding: 10px;">
    <div style="background: #0e2240; color: white; padding: 15px; border-radius: 5px; border: 1px solid; display: inline-block;">
      <span>Olá! Para acessar as funções do sistema,
        <a href="/login" style="font-weight: bold; color: white; text-decoration: underline;">clique aqui</a>
        para fazer login.
      </span>
    </div>
  </div>
<?php endif; ?>

<div class="container-content">

  <?php if (isset($_SESSION['user_nivel']) && in_array((int)$_SESSION['user_nivel'], [0, 1], true)): ?>

    <div class="title-do-quadro">
      <h1>Editar Usuário: <?= htmlspecialchars($user->nome ?? '', ENT_QUOTES, 'UTF-8') ?> <span style="font-size: 18px; color: #ccc;">#<?= (int)$user->id ?></span></h1>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="alert alert--danger" style="color: red; text-align: center; margin-bottom: 15px;">
        <p><strong>Atenção, verifique os erros abaixo:</strong></p>
        <ul style="font-size: 20px; list-style-position: inside;">
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="form">
      <form method="post" action="/usuarios/<?= (int)$user->id ?>" class="form">

        <div class="div-btn">
          <label for="nome" style="color:white">Nome</label><br>
          <input
            id="nome"
            type="text"
            name="nome"
            value="<?= htmlspecialchars($_POST['nome'] ?? $user->nome ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required
            maxlength="100">
        </div>

        <div class="div-btn">
          <label for="email">Email</label><br>
          <input
            id="email"
            type="email"
            name="email"
            value="<?= htmlspecialchars($_POST['email'] ?? $user->email ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required
            maxlength="150">
        </div>

        <div class="div-btn">
          <label for="senha">Nova Senha <span style="font-weight: normal; font-size: 12px;">(deixe em branco para não alterar)</span></label><br>
          <input
            id="senha"
            type="password"
            name="senha">
        </div>

        <div class="div-btn">
          <label for="senha_confirmacao">Confirmar Nova Senha</label><br>
          <input
            id="senha_confirmacao"
            type="password"
            name="senha_confirmacao">
        </div>

        <?php if (isset($_SESSION['user_nivel']) && (int)$_SESSION['user_nivel'] === 1): ?>
          <div class="div-btn">
            <label for="nivel">Nível</label><br>
            <select name="nivel" id="nivel" style="padding: 8px; width: 100%; max-width: 400px; border-radius: 4px;">
              <option value="0" <?= ((int)($_POST['nivel'] ?? $user->admin ?? 0) === 0) ? 'selected' : '' ?>>Usuário</option>
              <option value="1" <?= ((int)($_POST['nivel'] ?? $user->admin ?? 0) === 1) ? 'selected' : '' ?>>Administrador</option>
            </select>
          </div>
        <?php endif; ?>

        <div class="container-de-redirects">
          <button type="submit" class="botao-enviar" onclick="return confirm('Os dados inseridos estão corretos?')">Salvar alterações</button>
          <a href="/usuarios" class="btn-redirect">Cancelar</a>
        </div>

      </form>
    </div>

  <?php else: ?>
    <div class="alert alert--danger">
      <p style="text-align: center; color: red;">Acesso negado.</p>
    </div>
  <?php endif; ?>

</div>
<script src="/script/script.js"></script>
