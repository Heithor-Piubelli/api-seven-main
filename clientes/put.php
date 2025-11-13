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
        $id = $postfields['id_cliente'];
        $tipo_usuario = $postfields['tipo_usuario'] ?? null;
        $nome = $postfields['nome'] ?? null;
        $email = $postfields['email'] ?? null;
        $senha = $postfields['senha'] ?? null;
        $aniversario = $postfields['aniversario'] ?? null;

        // Verifica campos obrigatórios
        if (empty($id)) {
            http_response_code(400);
            throw new Exception('ID do cliente é obrigatório');
        }
        if (empty($nome) || empty($tipo_usuario) || empty($email) || empty($senha) || empty($aniversario)) {
            http_response_code(400);
            throw new Exception('Todos os campos são obrigatórios');
        }

        // Converte aniversario de ddmmyyyy para yyyy-mm-dd se necessário
        if (preg_match('/^\d{8}$/', $aniversario)) {
            $data_convertida = DateTime::createFromFormat('dmY', $aniversario);
            if (!$data_convertida) {
                http_response_code(400);
                throw new Exception('Data de aniversário inválida. Use o formato ddmmyyyy ou yyyy-mm-dd.');
            }
            $aniversario = $data_convertida->format('Y-m-d');
        }

        $sql = "
        UPDATE cliente SET 
            tipo_usuario = :tipo_usuario,
            nome = :nome, 
            email = :email,
            senha = :senha,
            aniversario = :aniversario
        WHERE id_cliente = :id
        ";

        $stmt = $conexao->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':tipo_usuario', $tipo_usuario, PDO::PARAM_STR);
        $stmt->bindParam(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':senha', $senha, PDO::PARAM_STR);
        $stmt->bindParam(':aniversario', $aniversario, PDO::PARAM_STR); // CORRIGIDO: era INT

        $stmt->execute();

        $result = array(
            'status' => 'success',
            'message' => 'Cliente alterado com sucesso!'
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
