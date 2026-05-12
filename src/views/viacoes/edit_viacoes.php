<?php

declare(strict_types=1);

use App\Models\Viacao;

/** @var Viacao $marca */
/** @var list<string> $errors */
/** @var array{nome: string,url: string, cidade: string, status: bool} $old */

?>
<link rel="icon" type="image" href="../media/favicon.ico">
<link rel="stylesheet" href="/styles/app_viacoes.css"> <!-- aqui é o direcionamento que antes
estava no layout que receberia um valor nulo e carregaria o layout da task raiisa,
mas como eu coloquei algo ele carrega o meu app_viacoes.css-->
<div class="title">
    <div class="img-qp">
        <img src="/media/logo_nova_grande.png"
    </div>
</div>
<?php if (isset($_SESSION['user_nivel']) && $_SESSION['user_nivel'] === 1): ?>
    <div style="background: gold; color: black; padding: 10px; text-align: center; width: 100%">
        <strong>MODO ADMINISTRADOR ATIVO</strong>
    </div>
<?php endif; ?>
<div class="title">
    <h1>Editar Viação: <?= $marca->nome ?></h1>
</div>
<?php if ($errors !== []): ?>
    <div class="alert alert--danger">
        <p><strong>Não tá facil,boy,dê uma olhada nisso:</strong></p>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="form">
    <form method="post" action="/viacoes/<?= (int)$marca->id ?>" enctype="multipart/form-data">
        <label for="brand">Nome da Viação</label><br>
        <input
                id="brand"
                type="text"
                name="nome"
                value="<?= htmlspecialchars($old['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required
                maxlength="100"
        >
        <br>
        <label for="brand">Logo</label>
        <br>
        <input
                type="file"
                id="brand"
                name= "logo"
        >
        <br>
        <label for="brand2">Cidade de Criação</label>
        <br>
        <input
                id="brand2"
                type="text"
                name="cidade"
                value="<?= htmlspecialchars($old['cidade'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required
                maxlength="150"
        ><br>
        <label for="description">Url</label><br>
        <input id="brand3" name="url" value="<?= htmlspecialchars($old['url']
                ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        <br>
        <label>Viação Ativa  </label><br>
            <input
                    type="checkbox"
                    name="status"
                    value="1"
                    <?= ($old['status'] ?? $marca->status) ? 'checked' : '' ?>>
        <br>

    <button class= "botao-enviar" type="submit"
            onclick="return confirm('Os dados inseridos estão corretos?')">Salvar alterações</button>
    </form>
</div>
<script src="/script/script.js"></script>