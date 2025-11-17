-- Criar o banco de dados
CREATE DATABASE IF NOT EXISTS formulario_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Selecionar o banco de dados
USE formulario_db;

-- Criar a tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    telefone VARCHAR(20),
    cidade VARCHAR(50),
    mensagem TEXT,
    newsletter TINYINT(1) DEFAULT 0,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserir alguns dados de exemplo (opcional)
INSERT INTO usuarios (nome, email, senha, telefone, cidade, mensagem, newsletter) VALUES
('João Silva', 'joao@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '(11) 9999-8888', 'sao-paulo', 'Esta é uma mensagem de exemplo', 1),
('Maria Santos', 'maria@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '(21) 7777-6666', 'rio-de-janeiro', NULL, 0);

-- Mostrar a estrutura da tabela criada
DESCRIBE usuarios;

-- Mostrar os dados inseridos (opcional)
SELECT * FROM usuarios;