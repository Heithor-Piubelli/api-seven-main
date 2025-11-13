<?php
//
header('Content-Type: application/json');

include("../conexao.php");
include("../headers.php");

try {
    // Recuperar informações de formulário vindo do Frontend
    $postfields = json_decode(file_get_contents('php://input'), true);

    // Verificar se existe informações de formulário
    if (!empty($postfields)) {
        $id = $postfields['id_produtos'];
        $plano = $postfields['plano'];
        $descricao = $postfields['descricao'];
        $preco = $postfields['preco'];
        $quantidade = $postfields['quantidade'];
        $id_categoria = $postfields['id_categoria'];
        // Verifica campos obrigatórios
        if (empty($id) || empty($plano) || empty($descricao) || empty($preco) || empty($quantidade) || empty($id_categoria)) {
            http_response_code(400);
            throw new Exception('Todos os campos são obrigatórios');
        }

        $sql = "
            UPDATE produtos SET
            plano = :plano,
            descricao = :descricao,
            preco = :preco,
            quantidade = :quantidade,
            id_categoria = :id_categoria
        WHERE id_produtos = :id
        ";

        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':plano', $plano, PDO::PARAM_STR);
        $stmt->bindParam(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindParam(':preco', $preco, PDO::PARAM_STR);
        $stmt->bindParam(':quantidade', $quantidade, PDO::PARAM_INT);
        $stmt->bindParam(':id_categoria', $id_categoria, PDO::PARAM_INT);

        $stmt->execute();

        $result = array(
            'status' => 'success',
            'message' => 'Produto alterado com sucesso!'
        );

    } else {
        http_response_code(400);
        throw new Exception('Nenhum dado foi enviado!');
    }

} catch (Exception $e) {
    $result = array(
        'status' => 'error',
        'message' => $e->getMessage(),
    );
} finally {
    echo json_encode($result);
    $conexao = null;
}
