<?php

declare(strict_types=1);
/** @var list<string> $errors */
/** @var array{nome: string, url: string, cidade: string, status: bool} $old */
?>
<link rel="stylesheet" href="/styles/app_viacoes.css">
<div class="title">
    <div class="img-qp">
        <img src="/media/logo_nova_grande.png">
    </div>
</div>
    <?php if ($errors !== []): ?>
        <div class="alert alert--danger" style="color: red; text-align: center; margin-bottom: 15px;">
            <p><strong>Pegamo o raky</strong></p>
            <ul style="font-size: 40px">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

<div class="form">
    <form method="post" action="/viacoes" class="form" enctype="multipart/form-data">

        <div class="div-btn">
            <label for="nome" style="color:white">Nome da Viação</label><br>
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
            <label for="logo">Logo</label><br>
            <input
                    type="file"
                    name="logo"
            >
        </div>

        <div class="div-btn">
            <label for="url">URL (Logotipo/Site)</label><br>
            <input
                    id="url"
                    type="url"
                    name="url"
                    value="<?= htmlspecialchars($old['url'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    maxlength="255"
            >
        </div>

        <div class="div-btn">
            <label for="cidade">Cidade</label><br>
            <input
                    id="cidade"
                    type="text"
                    name="cidade"
                    value="<?= htmlspecialchars($old['cidade'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    maxlength="100"
                    required
            >
        </div>
        <div class="div-btn">
            <label style="cursor: pointer; display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" name="status" value="1" <?= !empty($old['status']) ? 'checked' : '' ?>>
                Viação Ativa
            </label>
        </div>

        <div class="container-de-redirects">
            <button type="submit" class="botao-enviar">Salvar</button>
            <a href="/viacoes" class="btn-redirect">Cancelar</a>
        </div>
    </form>
</div>
<script src="/script/script.js"></script>