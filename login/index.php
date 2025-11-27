<?php
require_once '../headers.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    include "post.php";
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido']);
}