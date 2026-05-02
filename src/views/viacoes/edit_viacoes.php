<?php

declare(strict_types=1);

use App\Models\Viacao;

/** @var Viacao $marca */
/** @var list<string> $errors */
/** @var array{nome: string,url: string, cidade: string, status: bool} $old */

?>
<link rel="stylesheet" href="/app_viacoes.css"> <!-- aqui é o direcionamento que antes
estava no layout que receberia um valor nulo e carregaria o layout da task raiisa,
mas como eu coloquei algo ele carrega o meu app_viacoes.css-->
<h1>Editar Viação #<?= (string) $marca->nome ?></h1>

<?php if ($errors !== []): ?>
    <div class="alert alert--danger">
        <p><strong>Corrija os erros:</strong></p>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="/viacoes/<?=(int) $marca->id ?>" >
    <div>
        <label for="brand">Nome da Viação</label><br>
        <input
            id="brand"
            type="text"
            name="nome"
            value="<?= htmlspecialchars($old['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required
            maxlength="100"
        >
    </div>

    <div class="label">
        <label for="brand2">Cidade de Criação</label><br>
        <input
                id="brand2"
                type="text"
                name="cidade"
                value="<?= htmlspecialchars($old['cidade'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required
                maxlength="150"
        >
    </div>
    <div>
        <label for="description">Url</label><br>
        <input id="brand3" name="url" value="<?= htmlspecialchars($old['url']
                ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div>
        <label>
            <input
                    required
                    type="checkbox"
                   name="status"
                   value="1"
                    <?= ($old['status'] ?? $marca->status) ? 'checked' : '' ?>>
            Viação Ativa
        </label>
    </div>

    <button type="submit">Salvar alterações</button>
</form>
<div class="container-Redirects">

</div>
