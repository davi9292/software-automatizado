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
    <title>ACME Digital - Bem-vindo</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="card">
        <h1>Parabéns, você foi logado!</h1>
        <p class="subtitle">Suas credenciais utilizadas neste login:</p>

        <div class="field">
            <label>E-mail</label>
            <input type="text" id="cred-email" readonly>
        </div>

        <div class="field">
            <label>Senha</label>
            <input type="text" id="cred-senha" readonly>
        </div>

        <button type="button" id="btn-sair" onclick="sair()">Sair</button>

        <p class="switch-link"><a href="login.php" id="link-voltar">Voltar ao login</a></p>
    </div>

    <script>
        // As credenciais foram salvas temporariamente em sessionStorage pelo
        // auth.js logo após um login bem-sucedido (nunca trafegam pela URL
        // nem ficam guardadas no servidor). Aqui lemos e imediatamente
        // removemos esses valores.
        const email = sessionStorage.getItem('acme_email') || '';
        const senha = sessionStorage.getItem('acme_senha') || '';
        sessionStorage.removeItem('acme_email');
        sessionStorage.removeItem('acme_senha');

        if (!email && !senha) {
            // Acesso direto à página sem passar pelo login: volta para login.php.
            window.location.href = 'login.php';
        }

        document.getElementById('cred-email').value = email;
        document.getElementById('cred-senha').value = senha;

        function sair() {
            window.location.href = 'login.php';
        }
    </script>
</body>
</html>
