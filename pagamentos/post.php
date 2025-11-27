<?php
require_once '../headers.php';

$data = json_decode(file_get_contents("php://input"), true);
$valor = $data['valor'] ?? 50000;
$descricao = $data['descricao'] ?? 'Pagamento de teste';

try {
    $paymentIntent = \Stripe\PaymentIntent::create([
        'amount' => $valor,
        'currency' => 'brl',
        'description' => $descricao,
    ]);

    echo json_encode([
        'id' => $paymentIntent->id,
        'client_secret' => $paymentIntent->client_secret
    ]);
    exit;

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}