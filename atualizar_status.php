<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = trim($_POST['status'] ?? '');

if (!$id || $id <= 0 || !in_array($status, ['aberto', 'em andamento', 'concluido'], true)) {
    header('Location: listar_chamados.php?msg=erro');
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE chamados SET status = :status WHERE id = :id");
    $stmt->execute([
        ':status' => $status,
        ':id' => $id
    ]);

    header('Location: listar_chamados.php?msg=editado');
    exit;
} catch (PDOException $e) {
    header('Location: listar_chamados.php?msg=erro');
    exit;
}
