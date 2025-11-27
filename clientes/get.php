<?php
// Certifique-se de que a conexão $conn está definida antes deste script
include_once '../conexao.php';
include_once '../headers.php';
header('Content-Type: application/json; charset=utf-8');

try {
    // Inicializa variáveis
    $result = [];
    $stmt = null;

    // Verifica se há um ID na URL para consulta específica
    if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
        $id = $_GET["id"];

        $sql = "
            SELECT * 
            FROM clientes
            WHERE id_cliente = :id
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    } elseif (
        isset($_GET["email"]) && is_string($_GET["email"]) &&
        isset($_GET["senha"]) && is_string($_GET["senha"])
    ) {
        $email = trim($_GET["email"]);
        $senha = sha1(trim($_GET["senha"]));

        $sql = "
        SELECT * 
        FROM clientes
        WHERE email = :email
        AND senha = :senha
    ";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->bindValue(':senha', $senha, PDO::PARAM_STR);
    }

    // Verifica se há um NOME na URL para consulta
    elseif (isset($_GET["nome"]) && is_string($_GET["nome"])) {
        $nome = $_GET["nome"];

        $sql = "
            SELECT * 
            FROM clientes
            WHERE nome LIKE :nome
            ORDER BY nome
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':nome', '%' . $nome . '%', PDO::PARAM_STR);
    }
    // Verifica se há uma Cidade na URL para consulta
    elseif (isset($_GET["cidade"]) && is_string($_GET["cidade"])) {
        $cidade = $_GET["cidade"];

        $sql = "
            SELECT * 
            FROM clientes
            WHERE cidade LIKE :cidade
            ORDER BY nome
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':cidade', '%' . $cidade . '%', PDO::PARAM_STR);
    }
    // Consulta todos os clientes
    else {
        $sql = "
            SELECT * 
            FROM clientes
            ORDER BY nome
        ";
        $stmt = $conn->prepare($sql);
    }

    // Executar a sintaxe SQL
    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_OBJ);

    // Se for consulta de usuários (login), não processa endereço
    if (
        isset($_GET["email"]) && is_string($_GET["email"]) &&
        isset($_GET["senha"]) && is_string($_GET["senha"])
    ) {
        if (empty($data)) {
            http_response_code(204);
            exit;
        } else {
            $result = [
                'status' => 'success',
                'message' => 'Data found',
                'data' => $data
            ];
        }
    } else {
        // Processa endereço apenas para clientes
        if (empty($data)) {
            http_response_code(204);
            exit;
        } else {
            foreach ($data as $key => $cliente) {
                $data[$key]->endereco = [
                    'logradouro' => $cliente->logradouro ?? null,
                    'numero' => $cliente->numero ?? null,
                    'complemento' => $cliente->complemento ?? null,
                    'bairro' => $cliente->bairro ?? null,
                    'cidade' => $cliente->cidade ?? null,
                    'estado' => $cliente->estado ?? null,
                    'cep' => $cliente->cep ?? null
                ];
                unset($data[$key]->logradouro, $data[$key]->numero, $data[$key]->complemento, $data[$key]->bairro, $data[$key]->cidade, $data[$key]->estado, $data[$key]->cep);
            }
            $result = [
                'status' => 'success',
                'message' => 'Data found',
                'data' => $data
            ];
        }
    }
} catch (Exception $e) {
    $result = [
        'status' => 'error',
        'message' => 'Error: ' . $e->getMessage()
    ];
} finally {
    echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $conn = null;
}