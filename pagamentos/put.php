<?php
require_once '../headers.php';

$data = json_decode(file_get_contents("php://input"), true);
$paymentIntentId = $data['id_pagamentos'] ?? null;

if (!$paymentIntentId) {
    http_response_code(400);
    echo json_encode(['error' => 'ID do pagamento não enviado']);
    exit;
}

try {
    $paymentIntent = \Stripe\PaymentIntent::retrieve($paymentIntentId);//retrieve bsuca e volta detalhadamente o objeto do pagamento

    $stmt = $conn->prepare("
        INSERT INTO pagamentos (id_pagamentos, status, valor, descricao)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE status = VALUES(status)
    ");
    $stmt->execute([
        $paymentIntent->id,
        $paymentIntent->status,
        $paymentIntent->amount / 100,
        $paymentIntent->description ?? 'Pagamento via app'
    ]);

    echo json_encode([
        'success' => true,
        'status' => $paymentIntent->status
    ]);
    exit;

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Stripe: ' . $e->getMessage()]);
    exit;
}