-- =====================================================================
-- ACME Digital - Banco de dados (MySQL / MariaDB)
-- Compatível com XAMPP / phpMyAdmin (ambiente típico dos laboratórios SENAI)
--
-- Como usar:
--   1) Abra o phpMyAdmin (ou o cliente MySQL de sua preferência)
--   2) Importe este arquivo (aba "Importar" no phpMyAdmin), ou rode:
--        mysql -u root -p < sql/schema.sql
--   3) Ajuste as credenciais em db_mysql.php se necessário
-- =====================================================================

CREATE DATABASE IF NOT EXISTS acme_digital
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE acme_digital;

DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuário de demonstração usado nos testes automatizados (Selenium).
-- E-mail: admin@acme.com | Senha em texto puro: Admin123!
-- (o hash abaixo foi gerado com password_hash('Admin123!', PASSWORD_BCRYPT) em PHP)
INSERT INTO users (nome, email, senha_hash) VALUES (
    'Administrador ACME',
    'admin@acme.com',
    '$2b$10$YN1cSjfHgWixZ6S7Owrs4un4kKQVDGoDpZ3Aj5DEkhsWXAf.IbqSu'
);
