<?php


require __DIR__ . '../vendor/autoload.php';

define("STRIPE_SECRET_KEY", "sk_test_51SOM3OEw0KIUMOOXwdfkmdP8Xr5IY8LUSBrRgDhlam8tUb4p3k5jPm8TLJsWOnZUv82WZyeuw5ot3uPsMDJZ4Kpj008n1VG3Ki");
define("STRIPE_PUBLISHABLE_KEY", "pk_test_51SOM3OEw0KIUMOOXtWJTR6YsxelfAyvHpl4QCyGaX6ixikcRzgraFHoZA3sKJ79dIo5VJsJ8kiDxQ2zonnNVUdOs00IhUDLiI3");
// chaves da api do stripe que eu loguei com o usuario do google secundario
// instalei composer php e usei o require. criei um teste.php na raiz de api-backend para testar a conexao com o stripe
//Gavi189 - perfil do Gabriel no git hub

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

// Database connection settings
define('DB_HOST', '50.116.87.103'); // Database host
define('DB_USER', 'g1aco290_alunos'); // Database user
define('DB_PASS', 'Alunos@2025'); // Database password
define('DB_NAME', 'g1aco290_grupo03'); // Database name

try {
    // Create connection
    $conexao = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    // Set the PDO error mode to exception
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    // Handle connection error
    echo "Connection failed: " . $e->getMessage();
    exit;
}