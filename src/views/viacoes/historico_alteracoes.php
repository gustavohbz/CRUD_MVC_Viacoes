<?php
declare(strict_types=1);

/** @var list<\App\Models\RegistroAtividade> $historico */
?>

<div class="title">
    <div class="img-qp">
        <img src="/media/logo_nova_grande.png">
    </div>
</div>
<link rel="stylesheet" href="/styles/app_viacoes.css">

<body>
<?php if (isset($_SESSION['usuario_id'])): ?>
<!-- BLOCO PARA QUEM ESTÁ LOGADO -->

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
<!-- BLOCO PARA QUEM NÃO ESTÁ LOGADO -->
    <div class="title" style="text-align: right;">
        <div class="title-do-quadro" style="background: #0e2240; color: white; padding: 15px; border-radius: 5px; border: 1px solid ; display: inline-block;">
            <span>Olá! Para acessar as funções do sistema, por favor,
                <a href="/login" style="font-weight: bold; color: white; text-decoration: underline;">clique aqui</a> para fazer o login.
                E por favor não tente editar uma viação<a href="/viacoes/106/edit" style="color: green;text-decoration: none;"> CLICANDO AQUI</a>
            </span>
        </div>
    </div>
<?php endif; ?>
<div class="container-content">
    <?php if (isset($_SESSION['user_nivel']) && in_array($_SESSION['user_nivel'], [0, 1])): ?>
    <table>
        <thead>
        <tr>
            <th>Data</th>
            <th>Usuário</th>
            <th>ID Log</th>
            <th>Viação (ID)</th>
            <th>Ação</th>
            <th>Detalhes</th>
        </tr>
        </thead>

        <tbody>
        <?php if (empty($historico)): ?>
            <tr>
                <td colspan="6">Nenhum histórico encontrado.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($historico as $h): ?>
                <?php
                $classe = '';
                if ($h->acao == 'CADASTRAR') $classe = 'ativo';
                if ($h->acao == 'EXCLUIR') $classe = 'botao-delete2';
                if ($h->acao == 'EDITAR') $classe = 'botao-editar2';
                ?>
                <tr>
                    <td class="tdindex"><?= htmlspecialchars($h->data) ?></td>
                    <td class="tdindex"><?= htmlspecialchars($h->nomeUsuario ?? 'Admin') ?></td>
                    <td class="tdindex"><?= $h->id ?></td>
                    <td class="tdindex"><?= $h->registroId ?></td>
                    <td class="tdindex">
                        <span class="status-badge <?= $classe ?>"><?= $h->acao ?></span>
                    </td>
                    <td class="tdindex" style="text-align: center; font-size: 0.85em;">
                        <?php
                        $detalhes = json_decode($h->detalhes ?? '', true);

                        if (is_array($detalhes) && isset($detalhes['antes'])): ?>
                            <?php foreach ($detalhes['depois'] as $campo => $valorNovo):
                                $valorAntigo = $detalhes['antes'][$campo] ?? 'N/A'; ?>
                                <div>
                                    <strong><?= ucfirst($campo) ?>:</strong>
                                    <span style="color:red; text-decoration:line-through;"><?= $valorAntigo ?></span>
                                    ->
                                    <span style="color:green; font-weight:bold;"><?= $valorNovo ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <?= htmlspecialchars($h->detalhes ?? '') ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
</body>