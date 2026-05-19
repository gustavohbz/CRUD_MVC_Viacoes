<?php
declare(strict_types=1);

/** @var list<\App\Models\RegistroAtividade> $historico */
/** @var bool $erro */
/** @var string|null $mensagemErro */
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Histórico de Logs</title>
    <div class="title">
        <div class="img-qp">
            <img src="/media/logo_nova_grande.png" alt="Logo">
        </div>
    </div>
    <link rel="stylesheet" href="/styles/app_viacoes.css">
    <style>
        .diff-old { color: #d9534f; text-decoration: line-through; padding: 0 2px; }
        .diff-new { color: #28a745; font-weight: bold; padding: 0 2px; }
        .diff-arrow { color: #888; font-weight: bold; margin: 0 5px; }
        .log-item { margin-bottom: 4px; display: block; font-size: 0.9em; }
    </style>
</head>
<body>

<main class="container-content">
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
        <div class="title" style="text-align: right;">
            <div class="title-do-quadro" style="background: #0e2240; color: white; padding: 15px; border-radius: 5px; border: 1px solid ; display: inline-block;">
            <span>Olá! Para acessar as funções do sistema, por favor,
                <a href="/login" style="font-weight: bold; color: white; text-decoration: underline;">clique aqui</a> para fazer o login.
                E por favor não tente editar uma viação<a href="/viacoes/106/edit" style="color: green;text-decoration: none;"> CLICANDO AQUI</a>
            </span>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($erro): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($mensagemErro ?? 'Erro ao carregar o histórico.') ?>
        </div>
    <?php elseif (empty($historico)): ?>
        <p style="text-align: center; padding: 20px;">Nenhum registro encontrado para este item.</p>
    <?php else: ?>
        <div class="container-content">
            <?php if (isset($_SESSION['user_nivel']) && in_array($_SESSION['user_nivel'], [0, 1])): ?>
            <table class="table-logs">
                <thead>
                <tr>
                    <th>Data/Hora</th>
                    <th>Nome Usuário</th>
                    <th>ID Log</th>
                    <th>Tabela</th>
                    <th>ID Viação</th>
                    <th>Nome Viação</th>
                    <th>Ação</th>
                    <th>Detalhes</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($historico as $log): ?>
                    <?php
                    $classe = '';
                    if ($log->acao == 'CADASTRAR') $classe = 'ativo';
                    if ($log->acao == 'EXCLUIR') $classe = 'botao-delete2';
                    if ($log->acao == 'EDITAR') $classe = 'botao-editar2';
                    ?>
                    <tr>
                        <td class="tdindex"><?= htmlspecialchars($log->data) ?></td>
                        <td class="tdindex"><?= htmlspecialchars($log->nomeUsuario ?? 'Sistema') ?></td>
                        <td class="tdindex"><?= $log->id ?></td>
                        <td class="tdindex"><?= htmlspecialchars($log->tabela) ?></td>
                        <td class="tdindex"><?= $log->registroId ?></td>
                        <td class="tdindex"><?= htmlspecialchars($log->nome_viacoes ?? '---') ?></td>
                        <td class="tdindex">
                            <span class="status-badge <?= $classe ?>"><?= $log->acao ?></span>
                        </td>
                        <td class="tdindex">
                            <?php
                            $detalhes = json_decode($log->detalhes ?? '', true);

                            if (is_array($detalhes) && isset($detalhes['antes'], $detalhes['depois'])): ?>
                                <?php foreach ($detalhes['depois'] as $campo => $valorNovo):
                                    $valorAntigo = $detalhes['antes'][$campo] ?? 'N/A'; ?>
                                    <span class="log-item">
                                    <strong><?= ucfirst($campo) ?>:</strong>
                                    <span class="diff-old"><?= htmlspecialchars((string)$valorAntigo) ?></span>
                                    <span class="diff-arrow">&rarr;</span>
                                    <span class="diff-new"><?= htmlspecialchars((string)$valorNovo) ?></span>
                                </span>
                                <?php endforeach; ?>

                            <?php elseif (is_array($detalhes)): ?>
                                <small><?= htmlspecialchars(json_encode($detalhes, JSON_UNESCAPED_UNICODE)) ?></small>

                            <?php else: ?>
                                <?= htmlspecialchars($log->detalhes ?? '') ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</main>

<footer>
    <div class="container-do-nav">
        <nav>
            <div class="btn-redirect">
                <a href="/tasks" style=" color:white;text-decoration: none;">Task</a>
            </div>
            <div class="btn-redirect">
                <a href="/tasks/create" style=" color:white;text-decoration: none;">Adicionar task</a>
            </div>
            <div class="btn-redirect">
                <a href="/viacoes" style=" color:white;text-decoration: none;">Index Viações</a>
            </div>
            <div class="btn-redirect">
                <a href="/viacoes/historico" style=" color:white;text-decoration: none;">Historico(CRUD)</a>
            </div>
            <div class="btn-redirect">
                <a href="/logs" style=" color:white;text-decoration: none;">Historico(Join)</a>
            </div>
            <div class="btn-redirect">
                <a href="/home" style=" color:white;text-decoration: none;">Home QP</a>
            </div>
            <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
                <div class="btn-redirect">
                    <a href="/viacoes/create" style=" color:white;text-decoration: none;">Nova Viação</a>
                </div>
                    <div  class="btn-redirect">
                        <a href="/viacoes/historico/exportar" style="color:white;text-decoration: none;">
                            Exportar para CSV
                        </a>
                    </div>
            <?php endif; ?>
        </nav>
    </div>
</footer>
</body>
</html>