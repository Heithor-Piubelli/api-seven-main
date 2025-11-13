<?php

include("../conexao.php");
include("../headers.php");

header('Content-Type: application/json');

try {
    // Recuperar informações de formulário vindo do Frontend
    $postfields = json_decode(file_get_contents('php://input'), true);

    // Verificar se existe informações de formulário
    if (!empty($postfields)) {
        $plano = $postfields['plano'];
        $descricao = $postfields['descricao'];
        $preco = $postfields['preco'];
        $quantidade = $postfields['quantidade'];
        $id_categoria = $postfields['id_categoria'];

        // Verifica campos obrigatórios
        if (empty($plano) || empty($descricao) || empty($preco) || empty($quantidade) || empty($id_categoria)) {
            http_response_code(400);
            throw new Exception('Todos os campos são obrigatórios');
        }

        $sql = "
        INSERT INTO produtos (plano, descricao, preco, quantidade, id_categoria) VALUES 
        (
            :plano, 
            :descricao, 
            :preco, 
            :quantidade,
            :id_categoria
        )";

        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':plano', $plano, PDO::PARAM_STR);
        $stmt->bindParam(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindParam(':preco', $preco, PDO::PARAM_STR);
        $stmt->bindParam(':quantidade', $quantidade, PDO::PARAM_INT);
        $stmt->bindParam(':id_categoria', $id_categoria, PDO::PARAM_INT);
        $stmt->execute();

        $result = array(
            'status' => 'success',
            'message' => 'Produto cadastrado com sucesso!'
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