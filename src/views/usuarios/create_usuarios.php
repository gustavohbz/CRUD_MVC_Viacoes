<?php

declare(strict_types=1);

/** @var list<string> $errors */
/** @var array{nome: string, email: string, nivel: int} $old */

?>
<link rel="stylesheet" href="/styles/app_viacoes.css">

<div class="title">
  <div class="img-qp">
    <img src="/media/logo_nova_grande.png" alt="Logo">
  </div>
</div>

<?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
  <div style="background: gold; color: black; padding: 10px; text-align: center; width: 100%">
    <strong>MODO ADMINISTRADOR ATIVO</strong>
  </div>
<?php endif; ?>

<div class="title-do-quadro">
  <h1>Criar Novo Usuário</h1>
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
  <form method="post" action="/usuarios" class="form">

    <div class="div-btn">
      <label for="nome" style="color:white">Nome do Usuário</label><br>
      <input
        id="nome"
        type="text"
        name="nome"
        value="<?= htmlspecialchars($old['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        required
        maxlength="100"
      >
    </div>

    <div class="div-btn">
      <label for="email">E-mail</label><br>
      <input
        id="email"
        type="email"
        name="email"
        value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        required
        maxlength="150"
      >
    </div>

    <div class="div-btn">
      <label for="senha">Senha</label><br>
      <input
        id="senha"
        type="password"
        name="senha"
        required
      >
    </div>

    <div class="div-btn">
      <label for="senha_confirmacao">Confirmar Senha</label><br>
      <input
        id="senha_confirmacao"
        type="password"
        name="senha_confirmacao"
        required
      >
    </div>

    <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
      <div class="div-btn">
        <label for="nivel">Nível de Acesso</label><br>
        <select name="nivel" id="nivel" style="padding: 8px; width: 100%; max-width: 400px; border-radius: 4px;">
          <option value="0" <?= (isset($old['nivel']) && (int)$old['nivel'] === 0) ? 'selected' : '' ?>>Usuário</option>
          <option value="1" <?= (isset($old['nivel']) && (int)$old['nivel'] === 1) ? 'selected' : '' ?>>Administrador</option>
        </select>
      </div>
    <?php endif; ?>

    <div class="container-de-redirects">
      <button type="submit" class="botao-enviar">Salvar</button>
      <a href="/usuarios" class="btn-redirect">Cancelar</a>
    </div>
  </form>
</div>
<script src="/script/script.js"></script>
