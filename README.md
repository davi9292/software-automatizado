# ACME Digital — Login e Cadastro Seguros + Testes Automatizados (Selenium)

Projeto desenvolvido para o Exercício de Fixação e Aprofundamento do curso técnico
de Desenvolvimento de Sistemas (SENAI — Prof. Luis Felipe Cardoso).

## 📁 Estrutura do projeto

```
acme-digital/
├── login.php               # Tela de login
├── bemvindo.php              # Tela pós-login, exibe as credenciais usadas
├── cadastro.php             # Tela de cadastro
├── process_login.php        # Backend: autenticação (PHP)
├── process_register.php     # Backend: cadastro de usuário (PHP)
├── db.php                   # Conexão PDO + SQLite (prepared statements) — opção padrão
├── db_mysql.php              # Conexão PDO + MySQL (alternativa, usa sql/schema.sql)
├── security.php             # Funções de validação / detecção de XSS e SQLi
├── package.json             # Dependências Node (Selenium)
├── testeAutomatizado.js     # Script de testes automatizados (Selenium)
├── sql/
│   └── schema.sql            # Script SQL (MySQL/MariaDB) do banco de dados
└── assets/
    ├── css/style.css
    ├── js/auth.js            # Integração com SweetAlert2 + fetch
    └── screenshots/          # Screenshots gerados pelos testes
```

## 🔧 Pré-requisitos

- **PHP 8+** com extensão `pdo_sqlite` habilitada (vem ativa por padrão na maioria das instalações)
- **Node.js 18+** e **npm**
- **Google Chrome** instalado + **ChromeDriver** compatível com a versão do Chrome
  (o pacote `selenium-webdriver` consegue localizar o ChromeDriver automaticamente
  se ele estiver no PATH do sistema)

## ▶️ Como rodar o projeto (backend PHP)

1. Entre na pasta do projeto:
   ```bash
   cd acme-digital
   ```
2. Suba o servidor embutido do PHP:
   ```bash
   php -S localhost:8000
   ```
3. Acesse no navegador:
   - Login: http://localhost:8000/login.php
   - Cadastro: http://localhost:8000/cadastro.php

Na primeira requisição, o arquivo `acme.sqlite` é criado automaticamente na
raiz do projeto, já com um usuário de demonstração:

| Campo | Valor            |
|-------|-------------------|
| E-mail | `admin@acme.com` |
| Senha  | `Admin123!`      |

## 🧪 Como rodar os testes automatizados (Selenium)

1. Instale as dependências do Node:
   ```bash
   npm install selenium-webdriver
   ```
   (ou simplesmente `npm install`, já que o `package.json` já lista a dependência)
2. Garanta que o servidor PHP do passo anterior esteja rodando em
   `http://localhost:8000` (o script usa essa URL por padrão — ajuste a
   constante `BASE_URL` no topo de `testeAutomatizado.js` se necessário).
3. Execute os testes:
   ```bash
   node testeAutomatizado.js
   ```
   ou
   ```bash
   npm test
   ```

O script abre o Chrome, executa cada cenário do array `testes`, lê o texto
da div `#mensagem` para conferir o resultado, salva um screenshot de cada
cenário em `assets/screenshots/` e imprime um resumo no terminal
(`X/Y testes passaram`). Um `relatorio_testes.json` também é salvo na pasta
de screenshots com o detalhe de cada execução.

### Cenários cobertos pelo array `testes`

1. Login correto (credenciais válidas)
2. Senha incorreta
3. E-mail vazio
4. Senha vazia
5. Tentativa de XSS no campo e-mail (`<script>alert("xss")</script>`)
6. Tentativa de SQL Injection no campo e-mail (`' OR '1'='1`)

## 🗄️ Sobre o banco de dados / backend

O projeto suporta **duas formas de banco**, escolha a que preferir:

### Opção A — SQLite (padrão, zero configuração)
- Usa `db.php`. O arquivo `acme.sqlite` é criado automaticamente na raiz do
  projeto na primeira requisição, já com o usuário de demonstração.
- Ideal para rodar rápido sem instalar servidor de banco.

### Opção B — MySQL / MariaDB (ex.: XAMPP), com `sql/schema.sql`
1. Suba o MySQL (ex.: inicie o Apache + MySQL no painel do XAMPP).
2. Importe o script `sql/schema.sql` (via phpMyAdmin → aba **Importar**,
   ou `mysql -u root -p < sql/schema.sql`). Ele cria o banco `acme_digital`
   e a tabela `users`, já com o usuário de demonstração `admin@acme.com`.
3. Ajuste, se necessário, as credenciais em `db_mysql.php`
   (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
4. Troque, em `process_login.php` e `process_register.php`, a linha
   `require_once __DIR__ . '/db.php';` para
   `require_once __DIR__ . '/db_mysql.php';`.

### Estrutura da tabela `users` (igual nas duas opções)

| Coluna       | Tipo                        | Observação                       |
|--------------|-----------------------------|-----------------------------------|
| id           | INTEGER / INT (auto-incr.)  | Chave primária                    |
| nome         | TEXT / VARCHAR(150)         | Nome completo do usuário          |
| email        | TEXT / VARCHAR(150) UNIQUE  | Usado como login                  |
| senha_hash   | TEXT / VARCHAR(255)         | Hash bcrypt (nunca texto puro)    |
| created_at   | TIMESTAMP                   | Data de criação                   |

- Senhas nunca são armazenadas em texto puro — usamos `password_hash()` /
  `password_verify()` (bcrypt) em ambas as opções.
- **Todas** as consultas usam *prepared statements* (`PDO::prepare` +
  parâmetros nomeados), o que impede SQL Injection mesmo que o usuário
  digite algo como `' OR '1'='1`.
- Como camada extra, `security.php` também detecta padrões suspeitos de
  XSS/SQLi antes mesmo de consultar o banco, retornando a mensagem
  "input inválido" para o usuário.

## 👋 Página pós-login (`bemvindo.php`)

Após um login bem-sucedido, o usuário é redirecionado automaticamente para
`bemvindo.php`, que mantém a mesma identidade visual (`assets/css/style.css`)
das telas de login/cadastro e exibe a mensagem "Parabéns, você foi logado!"
com o e-mail e a senha usados no login.

Detalhe de segurança: essas credenciais **não** trafegam pela URL nem ficam
armazenadas no servidor. O `auth.js` grava `email`/`senha` em
`sessionStorage` do navegador só no momento do sucesso do login;
`bemvindo.php` lê esses valores, exibe na tela e apaga do `sessionStorage`
em seguida. Se alguém tentar acessar `bemvindo.php` diretamente (sem passar
pelo login), a página redireciona de volta para `login.php`.

## 🔐 Resumo das proteções implementadas

- Bloqueio de envio com campos vazios (frontend e backend).
- Escapamento de saída com `htmlspecialchars()` para evitar XSS refletido.
- Filtro de padrões suspeitos de XSS (`<script>`, `onerror=`, `javascript:` etc.).
- Prepared statements (PDO) contra SQL Injection.
- Hash de senha com `password_hash()`/`password_verify()` (bcrypt).
- Mensagens de erro genéricas no login ("e-mail ou senha inválidos"), sem
  indicar qual dos dois campos está errado, para não facilitar enumeração
  de e-mails cadastrados.
- Todo o feedback visual usa **SweetAlert2** (nunca `alert()` nativo).

## 💬 Mensagens exibidas ao usuário (SweetAlert2)

| Situação                     | Ícone   | Mensagem                                      |
|-------------------------------|---------|------------------------------------------------|
| Login/cadastro com sucesso    | success | "Login realizado com sucesso!" / "Cadastro realizado com sucesso!" |
| Campo(s) vazio(s)             | warning | "Preencha e-mail e senha antes de continuar."   |
| Credenciais inválidas         | error   | "E-mail ou senha inválidos."                    |
| XSS ou SQLi detectado         | error   | "Input inválido detectado. Tente novamente."    |
| E-mail já cadastrado          | warning | "Este e-mail já está cadastrado."               |
