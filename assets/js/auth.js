/**
 * auth.js
 * ACME Digital - Lógica de front-end compartilhada por login.php e cadastro.php.
 *
 * Responsabilidades:
 *  - Enviar o formulário via fetch() (sem recarregar a página) para o
 *    respectivo endpoint PHP.
 *  - Exibir o resultado com SweetAlert2 (nunca com alert() nativo).
 *  - Escrever o texto do resultado dentro de #mensagem, para que o script
 *    Selenium (testeAutomatizado.js) consiga ler o resultado do teste.
 */

/**
 * Mostra o popup do SweetAlert2 de acordo com o "type" retornado pelo backend
 * e também atualiza a div #mensagem com o texto (usada pelo Selenium).
 */
function exibirResultado(data) {
    const mensagemDiv = document.getElementById('mensagem');

    const icones = {
        success: 'success',
        empty_fields: 'warning',
        invalid_credentials: 'error',
        invalid_input: 'error',
        duplicate_email: 'warning',
        server_error: 'error',
    };

    const titulos = {
        success: 'Sucesso!',
        empty_fields: 'Campos obrigatórios',
        invalid_credentials: 'Credenciais inválidas',
        invalid_input: 'Input inválido',
        duplicate_email: 'E-mail já cadastrado',
        server_error: 'Erro no servidor',
    };

    if (mensagemDiv) {
        mensagemDiv.textContent = data.message;
        mensagemDiv.className = data.status === 'success' ? 'success' : 'error';
    }

    Swal.fire({
        icon: icones[data.type] || (data.status === 'success' ? 'success' : 'error'),
        title: titulos[data.type] || (data.status === 'success' ? 'Sucesso' : 'Erro'),
        text: data.message,
        confirmButtonColor: '#1e3a8a',
    });
}

/**
 * Envia um formulário via fetch para o endpoint informado e trata a resposta JSON.
 */
async function enviarFormulario(form, endpoint) {
    try {
        const formData = new FormData(form);
        const response = await fetch(endpoint, {
            method: 'POST',
            body: formData,
        });
        const data = await response.json();
        exibirResultado(data);

        if (data.status === 'success' && form.dataset.redirect) {
            // No caso do login, guardamos as credenciais TEMPORARIAMENTE em
            // sessionStorage (nunca na URL, nunca no servidor) só para exibir
            // na tela de boas-vindas. sessionStorage.js em bemvindo.php lê e
            // apaga esses valores em seguida.
            if (form.id === 'form-login') {
                sessionStorage.setItem('acme_email', formData.get('email') || '');
                sessionStorage.setItem('acme_senha', formData.get('senha') || '');
            }
            setTimeout(() => {
                window.location.href = form.dataset.redirect;
            }, 1500);
        }
    } catch (erro) {
        const mensagemDiv = document.getElementById('mensagem');
        if (mensagemDiv) {
            mensagemDiv.textContent = 'Não foi possível conectar ao servidor.';
            mensagemDiv.className = 'error';
        }
        Swal.fire({
            icon: 'error',
            title: 'Erro de conexão',
            text: 'Não foi possível conectar ao servidor. Tente novamente.',
            confirmButtonColor: '#1e3a8a',
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('form-login');
    if (loginForm) {
        loginForm.addEventListener('submit', (event) => {
            event.preventDefault();
            enviarFormulario(loginForm, 'process_login.php');
        });
    }

    const cadastroForm = document.getElementById('form-cadastro');
    if (cadastroForm) {
        cadastroForm.addEventListener('submit', (event) => {
            event.preventDefault();
            enviarFormulario(cadastroForm, 'process_register.php');
        });
    }
});
