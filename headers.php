<?php
// Conecta-se ao banco de dados
require_once 'conexao.php';
$allowed_origins = [
    'http://localhost:3000',
    'http://localhost:8081',
    'http://localhost:8082',
    'http://localhost:8083',
    'http://localhost:8000',
    'https://meusite.com',
    'https://g1a.com.br/grupo-03/api-backend/',
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if (in_array($origin, $allowed_origins)) {
    header("Access-Control-Allow-Origin: $origin");
}

// Define as configurações de cabeçalho para permitir o acesso à API
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE'); // Permite métodos HTTP específicos
header('Access-Control-Allow-Headers: Content-Type, Authorization'); // Permite cabeçalhos específicos
header('Access-Control-Allow-Credentials: true'); // Permite o envio de cookies e credenciais
header('Content-Type: application/json; charset=utf-8'); // Define o tipo de conteúdo como JSON

// Define uma constante com o método HTTP da requisição
define('method', $_SERVER['REQUEST_METHOD']);