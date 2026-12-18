<?php

// Recupera as informações do arquivo .env
$name = $_ENV["DB_NAME"];
$user = $_ENV["DB_USER"];
$host = $_ENV["DB_HOST"];
$pass = $_ENV["DB_PASS"];
$port = $_ENV["DB_PORT"];

try {
    $pdo = new PDO(
        "pgsql:dbname=$name;host=$host;port=$port",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados.");
}
?>