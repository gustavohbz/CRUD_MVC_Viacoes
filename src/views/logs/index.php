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

    <?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
        <div style="background: gold; color: black; padding: 10px; text-align: center;">
            <strong>MODO ADMINISTRADOR ATIVO</strong>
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
            <table class="table-logs">
                <thead>
                <tr>
                    <th>Data/Hora</th>
                    <th>ID Log</th>
                    <th>Nome Usuário</th>
                    <th>Tabela</th>
                    <th>ID da Viação</th>
                    <th> Nome da Viação </th>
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
                        <!-- AJUSTE AQUI: O Model já entrega a data pronta -->
                        <td class="tdindex"><?= htmlspecialchars($log->data) ?></td>

                        <td class="tdindex"><?= $log->id ?></td>
                        <td class="tdindex"><?= htmlspecialchars($log->nomeUsuario ?? 'Sistema') ?></td>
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
                <div class="btn-redirect">
                    <a href="/rebaixar-acesso" style=" color:white;text-decoration: none;" class="btn-danger">Sair do Modo Admin</a>
                </div>
            <?php endif; ?>
            <div class="btn-redirect">
                <a href="/virar-admin" style="color: yellow; text-decoration: none;">Virar Admin</a>
            </div>
            <div class="btn-redirect">
                <a href="/rebaixar-acesso" style="color: slategrey; text-decoration: none;">Virar Usuario Comum</a>
            </div>
        </nav>
    </div>
</footer>
</body>
</html>