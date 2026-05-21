<?php

declare(strict_types=1);

use App\Models\Viacao;

/** @var list<Viacao> $brands */

?>

<div class="title">
    <div class="img-qp">
        <img src="/media/logo_nova_grande.png"
    </div>
</div>

<?php if (count($brands) === 0): ?>
    <div class="container">
        <p>Nenhuma viação cadastrada.</p>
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
        <span>Olá, <?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário') ?>.</span>

        <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
            <span>Você tem permissão de administrador.</span>
        <?php else: ?>
            <span>Você está logado como usuário comum.</span>
        <?php endif; ?>

        <div class="container-do-header">
            <a href="/logout" style="color: red; margin-left: 15px; text-decoration: none; font-weight: bold;">Sair / Logout</a>
        </div>
    </div>

<?php else: ?>
    <div class="title-do-quadro" style="text-align: right; margin-bottom: 10px; padding: 10px;">
        <div class="title-do-quadro" style="background: #0e2240; color: white; padding: 15px; border-radius: 5px; border: 1px solid ; display: inline-block;">
            <span>Olá! Para acessar as funções do sistema, por favor,
                <a href="/login" style="font-weight: bold; color: white; text-decoration: underline;">clique aqui</a> para fazer o login.
                E por favor não tente editar uma viação<a href="/viacoes/106/edit" style="color: green;text-decoration: none;"> CLICANDO AQUI</a>
            </span>

        </div>
    </div>
<?php endif; ?>
</div>
<div class="container-content">
    <?php if (isset($_SESSION['user_nivel']) && in_array($_SESSION['user_nivel'], [0, 1])): ?>
    <!--a linha de cima é a parte de que se a sessao de usuario for 1 ou 0 ele aperece a tabela-->
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Nome da Viação</th>
            <th>Logo</th>
            <th>Cidade de Criação</th>
            <th>URL</th>
            <th>Status</th>
            <th>Data de Alteração
            <th>Data de Criação</th>
                <th>Ações</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($brands as $brand): ?>
            <?php
            $busca = glob("../public/uploads/" . $brand->id . "/*.jpg");
            $logo = !empty($busca) ? $busca[0] : "uploads/default.jpg";
            ?>
            <tr>
                <td><?= (int)$brand->id ?></td>
                <td class="nome_da_viacao"><?= htmlspecialchars($brand->nome, ENT_QUOTES, 'UTF-8') ?></td>
                <td class="logo">
                    <img src="/uploads/<?= ($brand->logo) ?>" width="110" height="44"
                </td>
                <td><?= htmlspecialchars($brand->cidade, ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($brand->url, ENT_QUOTES, 'UTF-8') ?></td>

                <td>
                    <span class="status-badge <?= $brand->status ? 'ativo' : 'inativo' ?>">
                        <?= $brand->status ? 'Ativa' : 'Inativa' ?>
                    </span>
                </td>

                <td><?= htmlspecialchars($brand->data_de_alteracao ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($brand->data_criacao ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></td>

                <td>
                    <div class="div-btn" onclick="clicar()" style="gap: 5px; display: flex; align-items: center;">
                        <?php if (isset($_SESSION['user_nivel']) && in_array($_SESSION['user_nivel'], [0, 1])): ?>
                            <a href="/viacoes/<?= (int)$brand->id ?>/edit" class="botao-editar"
                               style="padding: 5px 10px; font-size: 14px;width: 100px;">Editar</a>
                        <?php endif; ?>
 <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
                            <form method="post" action="/viacoes/<?= (int)$brand->id ?>/delete" style="display:inline;"
                                  onsubmit="return confirm('Excluir essa Viação?');">
                                <button type="submit" class="botao-delete-exclusao"
                                        style="padding: 5px 10px; font-size: 14px; cursor: pointer; width: 100px;">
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
    <?php endif; ?>
</div>
