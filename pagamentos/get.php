<?php
require_once '../conexao.php';
require_once '../headers.php';

try {
    $result = ['status' => 'error', 'message' => 'Nenhum dado encontrado'];

    if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
        $id = $_GET["id"];
        $sql = "SELECT * FROM pagamentos WHERE id_tabela = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    } else {
        $sql = "SELECT * FROM pagamentos ORDER BY data_registro DESC";
        $stmt = $conn->prepare($sql);
    }

    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_OBJ);

    if (!empty($data)) {
        $result = [
            'status' => 'success',
            'message' => 'Data found',
            'data' => $data
        ];
    } else {
        http_response_code(204); // No Content
        $result = ['status' => 'success', 'message' => 'No data', 'data' => []];
    }

} catch (Exception $e) {
    http_response_code(500);
    $result = ['status' => 'error', 'message' => $e->getMessage()];
} finally {
    echo json_encode($result);
    $conn = null;
}