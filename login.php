<?php
/*
 * Autores: Davi de Assis Fabricio e Vinicius Queiroz
 */
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACME Digital - Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- SweetAlert2 via CDN, usado para todo feedback ao usuário (sem alert() nativo) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="card">
        <h1>ACME Digital</h1>
        <p class="subtitle">Acesse sua conta</p>

        <form id="form-login" data-redirect="bemvindo.php">
            <div class="field">
                <label for="email">E-mail</label>
                <input type="text" id="email" name="email" placeholder="seuemail@acme.com" autocomplete="username">
            </div>

            <div class="field">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Sua senha" autocomplete="current-password">
            </div>

            <button type="submit" id="btn-login">Entrar</button>

            <!-- Div lida pelo script Selenium (testeAutomatizado.js) para capturar o resultado -->
            <div id="mensagem"></div>
        </form>

        <p class="switch-link">Não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
    </div>

    <script src="assets/js/auth.js"></script>
</body>
</html>
