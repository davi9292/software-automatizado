/**
 * testeAutomatizado.js
 * ACME Digital - Testes automatizados da tela de Login com Selenium WebDriver.
 *
 * Requisitos:
 *   npm install selenium-webdriver
 *   Chrome + ChromeDriver instalados (ou ajuste o Builder para outro browser).
 *
 * Como rodar:
 *   1) Suba o projeto PHP (ex.: php -S localhost:8000 dentro da pasta do projeto)
 *   2) Ajuste BASE_URL abaixo se necessário
 *   3) node testeAutomatizado.js
 */

const { Builder, By, until } = require('selenium-webdriver');
const fs = require('fs');
const path = require('path');

const BASE_URL = 'http://localhost/acme-digital/login.php';
const SCREENSHOT_DIR = path.join(__dirname, 'assets', 'screenshots');

// Garante que a pasta de screenshots existe.
if (!fs.existsSync(SCREENSHOT_DIR)) {
    fs.mkdirSync(SCREENSHOT_DIR, { recursive: true });
}

/**
 * Array de casos de teste obrigatórios.
 * Cada objeto descreve: nome do cenário, dados de entrada e o texto
 * esperado (ou parcial) dentro da div #mensagem após o submit.
 */
const testes = [
    {
        nome: 'Login correto',
        email: 'admin@acme.com',
        senha: 'Admin123!',
        esperado: 'sucesso',
    },
    {
        nome: 'Senha incorreta',
        email: 'admin@acme.com',
        senha: 'SenhaErrada123',
        esperado: 'inválidos',
    },
    {
        nome: 'E-mail vazio',
        email: '',
        senha: 'Admin123!',
        esperado: 'Preencha',
    },
    {
        nome: 'Senha vazia',
        email: 'admin@acme.com',
        senha: '',
        esperado: 'Preencha',
    },
    {
        nome: 'Tentativa de XSS no campo e-mail',
        email: '<script>alert("xss")</script>',
        senha: 'Admin123!',
        esperado: 'inválido',
    },
    {
        nome: 'Tentativa de SQL Injection no campo e-mail',
        email: "' OR '1'='1",
        senha: "' OR '1'='1",
        esperado: 'inválido',
    },
];

/**
 * Executa um único caso de teste: abre a página, preenche o formulário,
 * clica no botão de login, aguarda a mensagem de resultado e tira um
 * screenshot salvo em assets/screenshots/.
 */
async function executarTeste(driver, teste, indice) {
    await driver.get(BASE_URL);

    const campoEmail = await driver.wait(until.elementLocated(By.id('email')), 5000);
    const campoSenha = await driver.findElement(By.id('senha'));
    const botaoLogin = await driver.findElement(By.id('btn-login'));

    await campoEmail.clear();
    await campoEmail.sendKeys(teste.email);
    await campoSenha.clear();
    await campoSenha.sendKeys(teste.senha);
    await botaoLogin.click();

    // Aguarda o texto aparecer dentro de #mensagem (populado via fetch + JS).
    const mensagemEl = await driver.wait(until.elementLocated(By.id('mensagem')), 5000);
    await driver.wait(async () => {
        const texto = await mensagemEl.getText();
        return texto && texto.trim().length > 0;
    }, 7000);

    const textoResultado = await mensagemEl.getText();

    const passou = textoResultado.toLowerCase().includes(teste.esperado.toLowerCase());

    // Screenshot do resultado do teste.
    const nomeArquivo = `teste_${String(indice + 1).padStart(2, '0')}_${teste.nome
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9]+/g, '-')}.png`;
    const screenshot = await driver.takeScreenshot();
    fs.writeFileSync(path.join(SCREENSHOT_DIR, nomeArquivo), screenshot, 'base64');

    return {
        nome: teste.nome,
        textoResultado,
        esperado: teste.esperado,
        passou,
        screenshot: nomeArquivo,
    };
}

async function main() {
    const driver = await new Builder().forBrowser('chrome').build();
    const resultados = [];

    try {
        for (let i = 0; i < testes.length; i++) {
            const resultado = await executarTeste(driver, testes[i], i);
            resultados.push(resultado);

            const status = resultado.passou ? 'PASSOU' : 'FALHOU';
            console.log(`[${status}] ${resultado.nome} -> mensagem: "${resultado.textoResultado}"`);
        }
    } finally {
        await driver.quit();
    }

    const totalPassou = resultados.filter((r) => r.passou).length;
    console.log('\n--- RESUMO ---');
    console.log(`${totalPassou}/${resultados.length} testes passaram.`);

    // Salva um relatório simples em JSON junto com os screenshots.
    fs.writeFileSync(
        path.join(SCREENSHOT_DIR, 'relatorio_testes.json'),
        JSON.stringify(resultados, null, 2)
    );
}

main().catch((erro) => {
    console.error('Erro ao executar os testes automatizados:', erro);
    process.exit(1);
});
