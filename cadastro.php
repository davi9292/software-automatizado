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
    <title>ACME Digital - Cadastro</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- SweetAlert2 via CDN, usado para todo feedback ao usuário (sem alert() nativo) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="card">
        <h1>ACME Digital</h1>
        <p class="subtitle">Crie sua conta</p>

        <form id="form-cadastro" data-redirect="login.php">
            <div class="field">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome" placeholder="Seu nome" autocomplete="name">
            </div>

            <div class="field">
                <label for="email-cadastro">E-mail</label>
                <input type="text" id="email-cadastro" name="email" placeholder="seuemail@acme.com" autocomplete="username">
            </div>

            <div class="field">
                <label for="senha-cadastro">Senha</label>
                <input type="password" id="senha-cadastro" name="senha" placeholder="Mínimo 6 caracteres" autocomplete="new-password">
            </div>

            <div class="field">
                <label for="confirmar-senha">Confirmar senha</label>
                <input type="password" id="confirmar-senha" name="confirmar_senha" placeholder="Repita a senha" autocomplete="new-password">
            </div>

            <button type="submit" id="btn-cadastro">Cadastrar</button>

            <div id="mensagem"></div>
        </form>

        <p class="switch-link">Já tem conta? <a href="login.php">Fazer login</a></p>
    </div>

    <script src="assets/js/auth.js"></script>
</body>
</html>
