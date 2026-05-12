<?php
declare(strict_types=1);

/** @var list<\App\Models\RegistroAtividade> $historico */
?>
<div class="title">
    <div class="img-qp">
        <img src="/media/logo_nova_grande.png"
    </div>
</div>
<link rel="stylesheet" href="/styles/app_viacoes.css">

<body>
<?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
    <div style="background: gold; color: black; padding: 10px; text-align: center;">
        <strong>MODO ADMINISTRADOR ATIVO</strong>
    </div>
<?php endif; ?>
<div class="container-content">
    <table>
        <thead>
        <tr>
            <th>ID Log</th>
            <th>Usuário</th>
            <th>Viação (ID)</th>
            <th>Ação</th>
            <th>Detalhes da Mudança</th>
            <th>Data</th>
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
                    <td class="tdindex"><?= $h->id ?></td>
                    <td class="tdindex"><?= htmlspecialchars($h->nomeUsuario ?? 'Admin') ?></td>
                    <td class="tdindex"><?= $h->registroId ?></td>
                    <td class="tdindex">
                        <span class="status-badge <?= $classe ?>"><?= $h->acao ?></span>
                    </td>
                    <td class="tdindex" style="text-align: left; font-size: 0.85em;">
                        <?php
                        $detalhes = json_decode($h->detalhes ?? '', true);

                        if (is_array($detalhes) && isset($detalhes['antes'])): ?>
                            <?php foreach ($detalhes['depois'] as $campo => $valorNovo):
                                $valorAntigo = $detalhes['antes'][$campo] ?? 'N/A'; ?>
                                <div>
                                    <strong><?= ucfirst($campo) ?>:</strong>
                                    <span style="color:red; text-decoration:line-through;"><?= $valorAntigo ?></span>
                                    -
                                    <span style="color:green; font-weight:bold;"><?= $valorNovo ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <?= htmlspecialchars($h->detalhes ?? '') ?>
                        <?php endif; ?>
                    </td>
                    <td class="tdindex"><?= date('d/m/Y H:i', strtotime($h->data)) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
<script src="/script/script.js"></script>