<?php



try {

    // Verifica se há filtros na URL e prepara a consulta conforme o filtro
    if (isset($_GET["id_produtos"]) && is_numeric($_GET["id_produtos"])) {

        // Filtro por ID do cliente
        $sql = "
            SELECT *
            FROM produtos
            WHERE id_produtos = :id
        ";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':id', $_GET["id_produtos"], PDO::PARAM_INT);
    } elseif (isset($_GET["id_categoria"]) && is_numeric($_GET["id_categoria"])) {

        // Filtro por ID da categoria do cliente
        $sql = "
            SELECT *
            FROM produtos
            WHERE id_categoria = :id_categoria
            ORDER BY id_categoria
        ";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':id_categoria', $_GET["id_categoria"], PDO::PARAM_INT);
    } elseif (isset($_GET["plano"]) && is_string($_GET["plano"])) {

        // Filtro por plano do cliente (busca parcial)
        $sql = "
            SELECT *
            FROM produtos
            WHERE plano LIKE :plano
            ORDER BY id_categoria
        ";
        $stmt = $conexao->prepare($sql);
        $plano = "%" . $_GET["plano"] . "%";
        $stmt->bindParam(':plano', $plano, PDO::PARAM_STR);
    } elseif (isset($_GET["preco"]) && is_numeric($_GET["preco"])) {

        // Filtro por nome do cliente (busca parcial)
        $sql = "
            SELECT *
            FROM produtos
            WHERE preco = :preco
            ORDER BY preco
        ";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':preco', $_GET["preco"], PDO::PARAM_INT);
    } else {

        // Sem filtros, retorna todos os clientes ordenados por nome
        $sql = "
            SELECT *
            FROM produtos
            ORDER BY id_categoria
        ";
        $stmt = $conexao->prepare($sql);
    }

    // Executa a consulta
    $stmt->execute();

    $data = $stmt->fetchAll(PDO::FETCH_OBJ);

    // Verifica se o resultado está vazio
    if (empty($data)) {
        http_response_code(204); // No Content
        echo json_encode([
            'status' => 'empty',
            'message' => 'Nenhum produto encontrado.'
        ]);
        exit;
    }

    // Retorna o resultado da consulta
    echo json_encode([
        'status' => 'success',
        'message' => 'Consulta realizada com sucesso.',
        'data' => $data
    ]);
} catch (Exception $e) {

    // Em caso de erro, retorna status 500 e mensagem de erro
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Erro: ' . $e->getMessage()
    ]);
}

// Encerra a conexão com o banco de dados
$conexao = null;

exit;