<?php

header('Content-Type: application/json');

include("../conexao.php");
include("../headers.php");

try {

    // Verifica se há filtros na URL e prepara a consulta conforme o filtro
    if (isset($_GET["id_cliente"]) && is_numeric($_GET["id_cliente"])) {

        // Filtro por ID do cliente
        $sql = "
            SELECT *
            FROM cliente
            WHERE id_cliente = :id
        ";
        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':id', $_GET["id_cliente"], PDO::PARAM_INT);

    } elseif (isset($_GET["nome"]) && is_string($_GET["nome"])) {

        // Filtro por nome do cliente (busca parcial)
        $sql = "
            SELECT *
            FROM cliente
            WHERE nome LIKE :nome
            ORDER BY nome
        ";
        $stmt = $conexao->prepare($sql);
        $nome = "%" . $_GET["nome"] . "%";
        $stmt->bindParam(':nome', $nome, PDO::PARAM_STR);

    } elseif (isset($_GET["tipo_usuario"]) && is_string($_GET["tipo_usuario"])) {

        // Filtro por nome do cliente (busca parcial)
        $sql = "
            SELECT *
            FROM cliente
            WHERE tipo_usuario LIKE :tipo_usuario
            ORDER BY nome
        ";
        $stmt = $conexao->prepare($sql);
        $tipo = "%" . $_GET["tipo_usuario"] . "%";
        $stmt->bindParam(':tipo_usuario', $tipo, PDO::PARAM_STR);

    } elseif (isset($_GET["email"]) && is_string($_GET["email"])) {

        // Filtro por email do cliente (busca parcial)
        $sql = "
            SELECT *
            FROM cliente
            WHERE email LIKE :email
            ORDER BY nome
        ";
        $stmt = $conexao->prepare($sql);
        $email = "%" . $_GET["email"] . "%";
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);

    } else {

        // Sem filtros, retorna todos os clientes ordenados por nome
        $sql = "
            SELECT *
            FROM cliente
            ORDER BY nome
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
            'message' => 'Nenhum cliente encontrado.'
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

?>
