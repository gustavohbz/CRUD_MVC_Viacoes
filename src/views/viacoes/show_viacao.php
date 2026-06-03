<?php

declare(strict_types=1);

use App\Models\Viacao;
use App\Models\RegistroAtividade;

/** @var Viacao $brand */
/** @var list<RegistroAtividade> $historico */

?>
<link rel="stylesheet" href="/styles/app_viacoes.css">

<div class="title">
  <div class="img-qp">
    <img src="/media/logo_nova_grande.png" alt="Logo Quero Passagem">
  </div>
</div>

<?php if (isset($_SESSION['usuario_id'])): ?>

  <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
    <div style="background: gold; color: black; padding: 10px; text-align: center;">
      <strong>MODO ADMINISTRADOR ATIVO</strong>
    </div>
  <?php endif; ?>

  <div style="text-align: right; margin-bottom: 10px; padding: 10px;">
    <span>Olá, <?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário', ENT_QUOTES, 'UTF-8') ?>.</span>
    <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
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

  <?php if (!isset($_SESSION['user_nivel']) || !in_array((int)$_SESSION['user_nivel'], [0, 1], true)): ?>
    <p style="color: white; text-align: center; padding: 20px;">Faça login para visualizar os registros.</p>
  <?php else: ?>

    <div style="margin-bottom: 15px;">
      <a href="/viacoes" class="btn-redirect" style="display: inline-flex; align-items: center; height: 36px; padding: 0 14px;">
         Voltar à lista
      </a>
    </div>

    <div class="title-do-quadro">
      <h2><?= htmlspecialchars($brand->nome, ENT_QUOTES, 'UTF-8') ?>
        <span style="font-size: 16px; color: #aaa;">#<?= (int)$brand->id ?></span>
      </h2>
    </div>

    <?php if ($brand->deletado()): ?>
      <div style="background: #c0392b; color: white; padding: 10px; text-align: center; border-radius: 6px; margin-bottom: 15px; font-weight: bold;">
        Esta viação está marcada como deletada em <?= htmlspecialchars($brand->deleted_at ?? '', ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <table style="margin-bottom: 20px;">
      <thead>
        <tr>
          <th>Campo</th>
          <th>Valor</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><strong>Logo</strong></td>
          <td>
            <?php if ($brand->logo): ?>
              <img src="/uploads/<?= htmlspecialchars($brand->logo, ENT_QUOTES, 'UTF-8') ?>" height="40" alt="logo">
            <?php else: ?>
              —
            <?php endif; ?>
          </td>
        </tr>
        <tr>
          <td><strong>URL</strong></td>
          <td><?= htmlspecialchars($brand->url ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
          <td><strong>Cidade</strong></td>
          <td><?= htmlspecialchars($brand->cidade ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
          <td><strong>Status</strong></td>
          <td>
            <span class="status-badge <?= $brand->status ? 'ativo' : 'inativo' ?>">
              <?= $brand->status ? 'Ativa' : 'Inativa' ?>
            </span>
          </td>
        </tr>
        <tr>
          <td><strong>Criada em</strong></td>
          <td><?= htmlspecialchars($brand->data_criacao ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
          <td><strong>Última alteração</strong></td>
          <td><?= htmlspecialchars($brand->data_de_alteracao ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
      </tbody>
    </table>

    <?php if (!$brand->deletado()): ?>
      <div style="margin-bottom: 20px; display: flex; gap: 8px;">
        <a href="/viacoes/<?= (int)$brand->id ?>/edit" class="botao-editar"
           style="display: inline-flex; align-items: center; height: 36px; padding: 0 14px; text-decoration: none;">
          Editar
        </a>
        <?php if ((int)($_SESSION['user_nivel'] ?? 0) === 1): ?>
          <form method="post" action="/viacoes/<?= (int)$brand->id ?>/delete"
                onsubmit="return confirm('Excluir esta viação?');">
            <button type="submit" class="botao-delete-exclusao">Excluir</button>
          </form>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div style="margin-bottom: 20px;">
        <form method="post" action="/viacoes/<?= (int)$brand->id ?>/restore">
          <button type="submit" class="botao-editar" style="cursor: pointer;">Restaurar</button>
        </form>
      </div>
    <?php endif; ?>

    <div class="title-do-quadro" style="margin-top: 20px;">
      <h2>Histórico de alterações</h2>
    </div>

    <?php if (empty($historico)): ?>
      <p style="color: #ccc; text-align: center; padding: 15px;">Nenhum registro de atividade encontrado.</p>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Data</th>
            <th>Usuário</th>
            <th>Ação</th>
            <th>Detalhes</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($historico as $h): ?>
            <?php
            $classe = match($h->acao) {
              'CRIAR', 'CADASTRAR' => 'ativo',
              'EXCLUIR'            => 'botao-delete2',
              'RESTAURAR'          => 'editado',
              default              => 'botao-editar2',
            };
            ?>
            <tr>
              <td class="tdindex"><?= htmlspecialchars($h->data, ENT_QUOTES, 'UTF-8') ?></td>
              <td class="tdindex"><?= htmlspecialchars($h->nomeUsuario ?? 'Sistema', ENT_QUOTES, 'UTF-8') ?></td>
              <td class="tdindex">
                <span class="status-badge <?= $classe ?>"><?= htmlspecialchars($h->acao, ENT_QUOTES, 'UTF-8') ?></span>
              </td>
              <td class="tdindex" style="font-size: 0.85em; text-align: left;">
                <?= htmlspecialchars($h->detalhes ?? '', ENT_QUOTES, 'UTF-8') ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>

  <?php endif; ?>

</div>
