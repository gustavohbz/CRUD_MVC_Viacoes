<?php

declare(strict_types=1);
/** @var list<string> $errors */
/** @var array{nome: string, url: string, cidade: string, status: bool} $old */
?>

<h1>Criar Viação</h1>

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

<form method="post" action="/viacoes">
    <div>
        <label for="brand">Nome da Viação</label><br>
        <input
                id="nome"
                type="text"
                name="nome"
                value="<?= htmlspecialchars($old['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required
                maxlength="255"
        >
    </div>

    <div>
        <label for="url">URL (Logotipo/Site)</label><br>
        <input
                id="url"
                type="url"
                name="url"
                value="<?= htmlspecialchars($old['url'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                maxlength="255"
        >
    </div>

    <div>
        <label for="cidade">Cidade</label><br>
        <input
                id="cidade"
                type="text"
                name="cidade"
                value="<?= htmlspecialchars($old['cidade'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                maxlength="255"
        >
    </div>

    <div>
        <label>
            <input type="checkbox" name="status" value="1" <?= !empty($old['status']) ? 'checked' : '' ?>>
            Viação Ativa
        </label>
    </div>

    <div style="margin-top: 20px;">
        <button type="submit">Salvar</button>
        <a href="/viacoes">Cancelar</a>
    </div>
</form>