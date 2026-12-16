<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: listar_chamados.php?msg=erro');
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM chamados WHERE id = :id");
    $stmt->execute([':id' => $id]);

    header('Location: listar_chamados.php?msg=excluido');
    exit;
} catch (PDOException $e) {
    header('Location: listar_chamados.php?msg=erro');
    exit;
}
