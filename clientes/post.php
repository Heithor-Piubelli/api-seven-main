<?php

header('Content-Type: application/json');

include("../conexao.php");
include("../headers.php");

try {
    // Recuperar informações de formulário vindo do Frontend
    $postfields = json_decode(file_get_contents('php://input'), true);

    // Verificar se existe informações de formulário
    if (!empty($postfields)) {
        $tipo_usuario = $postfields['tipo_usuario'] ?? null;
        $nome = $postfields['nome'] ?? null;
        $email = $postfields['email'] ?? null;
        $senha = $postfields['senha'] ?? null;
        $aniversario = $postfields['aniversario'] ?? null;

        // Verifica campos obrigatórios
        if (empty($nome) || empty($tipo_usuario) || empty($email) || empty($senha) || empty($aniversario)) {
            http_response_code(400);
            throw new Exception('Todos os campos são obrigatórios');
        }

        $sql = "
        INSERT INTO cliente (tipo_usuario, nome, email, senha, aniversario) VALUES 
        (
            :tipo, 
            :nome, 
            :email, 
            :senha,
            :aniversario
        )";

        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':tipo', $tipo_usuario, PDO::PARAM_STR);
        $stmt->bindParam(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':senha', $senha, PDO::PARAM_STR);
        $stmt->bindParam(':aniversario', $aniversario, PDO::PARAM_STR);
        $stmt->execute();

        $result = array(
            'status' => 'success',
            'message' => 'Cliente cadastrado com sucesso!'
        );
    } else {
        http_response_code(400);
        // Se não existir dados, retornar erro
        throw new Exception('Nenhum dado foi enviado!');
    }
} catch (Exception $e) {
    // Se houver erro, retorna o erro
    $result = array(
        'status' => 'error',
        'message' => $e->getMessage(),
    );
} finally {
    // Retorna os dados em formato JSON
    echo json_encode($result);
    // Fecha a conexão com o banco de dados
    $conexao = null;
}