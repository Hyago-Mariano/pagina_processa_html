<?php
// processar.php
include 'config.php';

// Verificar se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Receber e sanitizar os dados
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = $_POST['senha'];
    $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS);
    $cidade = filter_input(INPUT_POST, 'cidade', FILTER_SANITIZE_SPECIAL_CHARS);
    $mensagem = filter_input(INPUT_POST, 'mensagem', FILTER_SANITIZE_SPECIAL_CHARS);
    $newsletter = isset($_POST['newsletter']) ? 1 : 0;

    // Validar dados obrigatórios
    $erros = [];

    if (empty($nome)) {
        $erros[] = "Nome é obrigatório";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "E-mail inválido";
    }

    if (empty($senha)) {
        $erros[] = "Senha é obrigatória";
    }

    // Se não houver erros, processar os dados
    if (empty($erros)) {
        $database = new Database();
        $db = $database->getConnection();

        try {
            // Hash da senha
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

            // Preparar a query SQL
            $query = "INSERT INTO usuarios 
                     (nome, email, senha, telefone, cidade, mensagem, newsletter) 
                      VALUES 
                     (:nome, :email, :senha, :telefone, :cidade, :mensagem, :newsletter)";

            $stmt = $db->prepare($query);

            // Bind dos parâmetros
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':senha', $senha_hash);
            $stmt->bindParam(':telefone', $telefone);
            $stmt->bindParam(':cidade', $cidade);
            $stmt->bindParam(':mensagem', $mensagem);
            $stmt->bindParam(':newsletter', $newsletter);

            // Executar a query
            if ($stmt->execute()) {
                $sucesso = "Cadastro realizado com sucesso!";
            } else {
                $erros[] = "Erro ao cadastrar. Tente novamente.";
            }

        } catch(PDOException $exception) {
            if ($exception->getCode() == 23000) { // Código para duplicata
                $erros[] = "Este e-mail já está cadastrado.";
            } else {
                $erros[] = "Erro no banco de dados: " . $exception->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processamento do Formulário</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .mensagem {
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            text-align: center;
        }

        .sucesso {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .erro {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .dados-cadastro {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 4px;
            margin: 20px 0;
        }

        .dados-cadastro h3 {
            color: #333;
            margin-bottom: 15px;
        }

        .dados-cadastro p {
            margin: 8px 0;
            color: #555;
        }

        .botao {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 10px;
            transition: background-color 0.3s;
        }

        .botao:hover {
            background-color: #0056b3;
        }

        .lista-erros {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
        }

        .lista-erros ul {
            margin-left: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Processamento do Cadastro</h1>

        <?php if (isset($sucesso)): ?>
            <div class="mensagem sucesso">
                <?php echo $sucesso; ?>
            </div>

            <div class="dados-cadastro">
                <h3>Dados Cadastrados:</h3>
                <p><strong>Nome:</strong> <?php echo htmlspecialchars($nome); ?></p>
                <p><strong>E-mail:</strong> <?php echo htmlspecialchars($email); ?></p>
                <p><strong>Telefone:</strong> <?php echo htmlspecialchars($telefone ?: 'Não informado'); ?></p>
                <p><strong>Cidade:</strong> <?php echo htmlspecialchars($cidade ?: 'Não informada'); ?></p>
                <p><strong>Newsletter:</strong> <?php echo $newsletter ? 'Sim' : 'Não'; ?></p>
                <?php if ($mensagem): ?>
                    <p><strong>Mensagem:</strong> <?php echo nl2br(htmlspecialchars($mensagem)); ?></p>
                <?php endif; ?>
            </div>

            <a href="index.html" class="botao">Fazer Novo Cadastro</a>

        <?php elseif (!empty($erros)): ?>
            <div class="lista-erros">
                <h3>Erros encontrados:</h3>
                <ul>
                    <?php foreach ($erros as $erro): ?>
                        <li><?php echo $erro; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <a href="index.html" class="botao">Voltar ao Formulário</a>

        <?php else: ?>
            <div class="mensagem erro">
                Nenhum dado foi submetido.
            </div>
            <a href="index.html" class="botao">Ir para o Formulário</a>
        <?php endif; ?>
    </div>
</body>
</html>