<?php
declare(strict_types=1);

/** @var bool $erro */
/** @var string|null $mensagemErro */
/** @var bool|null $precisaLogarAviso */
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <div class="title">
        <div class="img-qp">
            <img src="/media/logo_nova_grande.png">
        </div>
    </div>
    <link rel="stylesheet" href="/styles/app_viacoes.css">
</head>
<body>

<?php if (isset($_GET['error']) && $_GET['error'] === '1'): ?>
    <div style="color: white; background-color: #ff4d4d; padding: 10px; margin: 10px auto; max-width: 300px; border-radius: 5px; text-align: center; font-family: sans-serif;">
        Usuário ou senha incorretos.
    </div>
<?php endif; ?>
<div class="formulario" style="margin-bottom: 15px;margin-top: 1px;">
    <h1 class="title-do-quadro" style="color:white;">Login</h1>
    <form class= "formulario" action="/login" method="POST" style="display: grid; max-width: 300px; margin: 15px auto 0 auto; gap: 10px;">
    <input type="email" name="email" required placeholder="E-mail" style="padding: 8px;">
    <input type="password" name="password" required placeholder="Senha" style="padding: 8px;">
    <button type="submit" style="padding: 10px; cursor: pointer;">Entrar</button>
</form>
</div>

<!-- script js nativo-->
<?php if (isset($precisaLogarAviso) && $precisaLogarAviso === true): ?>
    <script>
        alert('Você precisa estar logado para realizar essa ação');
    </script>
<?php endif; ?>
<!-- gustavo@admin.com - senha_criptografada;
     jorginho@usuario.com - senha_dojorginho-->
</body>
<footer>
    <div class="container-do-nav">
        <nav class="container-organizacao">

            <div class="quadro-organização">
                <div class="title-do-quadro">
                    <a style="margin-bottom: 14px;">Tasks App Main</a>
                </div>
                <div class="btn-redirect">
                    <a href="/tasks" style=" color:white;text-decoration: none;">Task</a>
                </div>
                <div class="btn-redirect">
                    <a href="/tasks/create" style=" color:white;text-decoration: none;">Adicionar task</a>
                </div>
            </div>

            <div class="quadro-organização">
                <div class="title-do-quadro">
                    <a>Tabela Viações App</a>
                </div>
                <div class="btn-redirect">
                    <a href="/viacoes" style=" color:white;text-decoration: none;">Tabela Home</a>
                </div>

            </div>
            <div class="quadro-organização">
                <div class="title-do-quadro">
                    <a>Históricos</a>
                </div>
                <div class="btn-redirect">
                    <a href="/viacoes/historico" style=" color:white;text-decoration: none;">Historico(Simples)</a>
                </div>
                <div class="btn-redirect">
                    <a href="/logs" style=" color:white;text-decoration: none;">Histórico(Join)
                    </a>
                </div>
            </div>

            <div class="quadro-organização">
                <a class="title-do-quadro">Redirecionamento à Página QP</a>
                <div class="btn-redirect">
                    <a href="/home" style=" color:white;text-decoration: none;">Home QP</a>
                </div>
            </div>
        </nav>
</html>