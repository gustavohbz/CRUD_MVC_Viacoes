<?php

declare(strict_types=1);

use App\Models\Viacao;

/** @var list<Viacao> $brands */
/** @var array $paginacao */
/** @var array $filtros */

?>

<div class="title">
  <div class="img-qp">
    <img src="/media/logo_nova_grande.png" alt="Logo Quero Passagem">
  </div>
</div>

<?php if (isset($_SESSION['usuario_id'])): ?>
  <?php if ((int)($_SESSION['user_nivel'] ?? 0) === 1): ?>
    <div style="background: gold; color: black; padding: 10px; text-align: center; font-weight: bold;">
      MODO ADMINISTRADOR ATIVO
    </div>
  <?php endif; ?>
  <div style="text-align: right; padding: 10px;">
    <span>Olá, <?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário', ENT_QUOTES, 'UTF-8') ?>.</span>
    <a href="/logout" style="color: red; margin-left: 15px; text-decoration: none; font-weight: bold;">Sair / Logout</a>
  </div>
<?php else: ?>
  <div style="text-align: right; padding: 10px;">
    <div style="background: #0e2240; color: white; padding: 15px; border-radius: 5px; display: inline-block;">
      <span>Para acessar o sistema, <a href="/login" style="font-weight: bold; color: white; text-decoration: underline;">faça login</a>.</span>
    </div>
  </div>
<?php endif; ?>

<div class="container-content">

  <?php if (!isset($_SESSION['user_nivel']) || !in_array((int)$_SESSION['user_nivel'], [0, 1], true)): ?>
    <p style="color: white; text-align: center; padding: 20px;">Faça login para ver as viações.</p>
  <?php else: ?>

    <?php
    // Monta query string preservando filtros ativos para links de paginação
    $queryFiltros = array_filter([
      'nome'              => $filtros['nome'],
      'cidade'            => $filtros['cidade'],
      'status'            => $filtros['status'],
      'mostrar_deletados' => $filtros['mostrar_deletados'] ? '1' : '',
    ]);
    ?>

    <form method="get" action="/viacoes"
          style="display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap; margin-bottom: 15px; padding: 10px; background: #1a3560; border-radius: 8px;">
      <div>
        <label style="display: block; margin-bottom: 4px;">Nome</label>
        <input type="text" name="nome"
               value="<?= htmlspecialchars($filtros['nome'], ENT_QUOTES, 'UTF-8') ?>"
               style="padding: 6px; border-radius: 4px; border: none;">
      </div>
      <div>
        <label style="display: block; margin-bottom: 4px;">Cidade</label>
        <input type="text" name="cidade"
               value="<?= htmlspecialchars($filtros['cidade'], ENT_QUOTES, 'UTF-8') ?>"
               style="padding: 6px; border-radius: 4px; border: none;">
      </div>
      <div>
        <label style="display: block; margin-bottom: 4px;">Status</label>
        <select name="status" style="padding: 6px; border-radius: 4px; border: none;">
          <option value="">Todos</option>
          <option value="1" <?= $filtros['status'] === '1' ? 'selected' : '' ?>>Ativo</option>
          <option value="0" <?= $filtros['status'] === '0' ? 'selected' : '' ?>>Inativo</option>
        </select>
      </div>
      <div style="display: flex; align-items: center; gap: 6px; padding-bottom: 4px;">
        <input type="checkbox" name="mostrar_deletados" value="1" id="chk_del_v"
          <?= !empty($filtros['mostrar_deletados']) ? 'checked' : '' ?>>
        <label for="chk_del_v" style="margin: 0;">Mostrar deletados</label>
      </div>
      <button type="submit" class="botao-enviar" style="margin: 0; padding: 8px 16px;">Filtrar</button>
      <a href="/viacoes" class="btn-redirect" style="display: inline-flex; align-items: center; height: 36px;">Limpar</a>

      <?php if ((int)($_SESSION['user_nivel'] ?? 0) === 1): ?>
        <a href="/viacoes/create" class="botao-editar" style="display: inline-flex; align-items: center; height: 36px; margin-left: auto;">
          + Nova Viação
        </a>
      <?php endif; ?>
    </form>

    <?php if (count($brands) === 0): ?>
      <p style="color: white; text-align: center; padding: 20px;">Nenhuma viação encontrada.</p>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Logo</th>
            <th>Cidade</th>
            <th>URL</th>
            <th>Status</th>
            <th>Alteração</th>
            <th>Criação</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($brands as $brand): ?>
            <tr style="<?= $brand->deletado() ? 'background: #f5f5f5; opacity: 0.75;' : '' ?>">
              <td><?= (int)$brand->id ?></td>
              <td class="nome_da_viacao"><?= htmlspecialchars($brand->nome, ENT_QUOTES, 'UTF-8') ?></td>
              <td>
                <?php if ($brand->logo): ?>
                  <img src="/uploads/<?= htmlspecialchars($brand->logo, ENT_QUOTES, 'UTF-8') ?>" width="80" height="32" alt="logo">
                <?php else: ?>
                  <span style="color:#999;">—</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($brand->cidade ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($brand->url ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
              <td>
                <?php if ($brand->deletado()): ?>
                  <span class="status-badge inativo">DELETADO</span>
                <?php else: ?>
                  <span class="status-badge <?= $brand->status ? 'ativo' : 'inativo' ?>">
                    <?= $brand->status ? 'Ativa' : 'Inativa' ?>
                  </span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($brand->data_de_alteracao ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($brand->data_criacao ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
              <td>
                <div class="div-btn" style="gap: 4px; display: flex; align-items: center; flex-wrap: wrap; justify-content: center;">
                  <a href="/viacoes/<?= (int)$brand->id ?>" class="btn-redirect"
                     style="padding: 5px 8px; font-size: 13px; width: 60px;">Ver</a>

                  <?php if ($brand->deletado()): ?>
                    <form method="post" action="/viacoes/<?= (int)$brand->id ?>/restore" style="display: inline;">
                      <button type="submit" class="botao-editar"
                              style="padding: 5px 8px; font-size: 13px; width: 80px; cursor: pointer;">
                        Restaurar
                      </button>
                    </form>
                  <?php else: ?>
                    <a href="/viacoes/<?= (int)$brand->id ?>/edit" class="botao-editar"
                       style="padding: 5px 8px; font-size: 13px; width: 60px;">Editar</a>

                    <?php if ((int)($_SESSION['user_nivel'] ?? 0) === 1): ?>
                      <form method="post" action="/viacoes/<?= (int)$brand->id ?>/delete" style="display: inline;"
                            onsubmit="return confirm('Excluir esta viação?');">
                        <button type="submit" class="botao-delete-exclusao"
                                style="padding: 5px 8px; font-size: 13px; width: 60px; cursor: pointer;">
                          Excluir
                        </button>
                      </form>
                    <?php endif; ?>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <?php if ($paginacao['total_paginas'] > 1): ?>
        <div style="display: flex; justify-content: center; align-items: center; gap: 12px; margin-top: 16px;">
          <?php if ($paginacao['pagina_atual'] > 1): ?>
            <a href="?<?= http_build_query(array_merge($queryFiltros, ['pagina' => $paginacao['pagina_atual'] - 1])) ?>"
               class="btn-redirect">← Anterior</a>
          <?php endif; ?>
          <span style="color: white;">
            Página <?= $paginacao['pagina_atual'] ?> de <?= $paginacao['total_paginas'] ?>
            (<?= $paginacao['total'] ?> registros)
          </span>
          <?php if ($paginacao['pagina_atual'] < $paginacao['total_paginas']): ?>
            <a href="?<?= http_build_query(array_merge($queryFiltros, ['pagina' => $paginacao['pagina_atual'] + 1])) ?>"
               class="btn-redirect">Próxima →</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>

  <?php endif; ?>
</div>
