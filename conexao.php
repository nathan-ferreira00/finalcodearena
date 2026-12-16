<?php
$host = 'localhost';
$port = '3306';
$dbname = 'code_arena_suporte';
$user = 'root';
$pass = 'senac';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Erro de conexão com o banco de dados: ' . htmlspecialchars($e->getMessage()));
}
