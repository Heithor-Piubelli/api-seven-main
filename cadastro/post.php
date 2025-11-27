<?php

// Lê o corpo da requisição JSON
$input = json_decode(file_get_contents("php://input"), true);

// Validação dos campos recebidos
$nome = $input['nome'] ?? '';
$email = $input['email'] ?? '';
$senha = $input['senha'] ?? '';

if (!$nome || !$email || !$senha) {
    http_response_code(400);
    echo json_encode(['error' => 'Campos obrigatórios não preenchidos.']);
    exit;
}

// Hash da senha (segurança)
// $hashedsenha = senha_hash($senha, senha_BCRYPT);

try {
    // Verifica se o e-mail já existe
    $checkStmt = $conexao->prepare("SELECT id_cliente FROM cliente WHERE email = :email");
    $checkStmt->execute(['email' => $email]);
    if ($checkStmt->rowCount() > 0) {
        http_response_code(409);
        echo json_encode(['error' => 'E-mail já cadastrado.']);
        exit;
    }

    // Insere novo cliente
    $stmt = $conexao->prepare("INSERT INTO cliente (nome, email, senha) VALUES (:nome, :email, :senha)");
    $stmt->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':senha' => $senha
    ]);

    http_response_code(201);
    echo json_encode(['message' => 'Cliente cadastrado com sucesso!']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro no servidor: ' . $e->getMessage()]);
}