<?php
declare(strict_types=1);

/** @var bool $erro */
/** @var string|null $mensagemErro */
?>
<?php
echo "voê precisa estar logado para realizar tal ação"
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<?php if (isset($_GET['error-naologado'])): ?>
    <div style="color: white; background-color: #ff4d4d; padding: 10px; margin: 10px auto; max-width: 300px; border-radius: 5px; text-align: center; font-family: sans-serif;">
        Usuário ou senha incorretos.Ou você precisa logar
    </div>
<?php endif; ?>

<form action="/login" method="POST" style="display: flex; flex-direction: column; max-width: 300px; margin: 0 auto; gap: 10px;">
    <input type="email" name="email" required placeholder="E-mail" style="padding: 8px;">
    <input type="password" name="password" required placeholder="Senha" style="padding: 8px;">
    <button type="submit" style="padding: 10px; cursor: pointer;">Entrar</button>
</form>
</body>
</html>