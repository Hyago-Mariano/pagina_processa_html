<?php
// criar_banco.php
$host = 'localhost';
$usuario = 'root';
$senha = '';

try {
    // Conectar ao MySQL (sem selecionar um banco específico)
    $pdo = new PDO("mysql:host=$host", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Criar o banco de dados
    $sql = "CREATE DATABASE IF NOT EXISTS formulario_db 
            CHARACTER SET utf8mb4 
            COLLATE utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "Banco de dados 'formulario_db' criado com sucesso!<br>";

    // Selecionar o banco de dados
    $pdo->exec("USE formulario_db");

    // Criar a tabela de usuários
    $sqlTabela = "CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        senha VARCHAR(255) NOT NULL,
        telefone VARCHAR(20),
        cidade VARCHAR(50),
        mensagem TEXT,
        newsletter TINYINT(1) DEFAULT 0,
        data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    $pdo->exec($sqlTabela);
    echo "Tabela 'usuarios' criada com sucesso!<br>";

} catch(PDOException $e) {
    die("ERRO: Não foi possível conectar. " . $e->getMessage());
}
?>