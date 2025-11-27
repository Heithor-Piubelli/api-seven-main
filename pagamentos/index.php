<?php
require_once '../headers.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    include "get.php";
} elseif ($method === 'POST') {
    include "post.php";
} elseif ($method === 'PUT') {
    include "put.php";
} elseif ($method === 'DELETE') {
    include "delete.php";
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Método não permitido']);
}