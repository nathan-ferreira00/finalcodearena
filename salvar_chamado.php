<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$solicitante = trim($_POST['solicitante'] ?? '');
$setor = trim($_POST['setor'] ?? '');
$titulo = trim($_POST['titulo-chamado'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$prioridade = trim($_POST['prioridade'] ?? '');
$dataAberta = trim($_POST['data-abertura'] ?? '');

$erro = '';
if ($solicitante === '' || $setor === '' || $titulo === '' || $descricao === '' || $prioridade === '' || $dataAberta === '') {
    $erro = 'Preencha todos os campos obrigatórios.';
} elseif (!in_array($prioridade, ['baixa', 'media', 'alta'], true)) {
    $erro = 'Prioridade inválida.';
} else {
    $parteData = explode('T', $dataAberta)[0];
    $parteData = explode(' ', $parteData)[0];
    $dataObj = DateTime::createFromFormat('Y-m-d', $parteData);
    $ano = $dataObj ? (int) $dataObj->format('Y') : 0;

    if (!$dataObj || $dataObj->format('Y-m-d') !== $parteData || $ano < 2000 || $ano > 2100) {
        $erro = 'Data de abertura inválida.';
    } else {
        $dataFormatada = $dataObj->format('Y-m-d');
    }
}

$sucesso = false;
if ($erro === '') {
    try {
        $sql = "INSERT INTO chamados (solicitante, setor, titulo, descricao, prioridade, status, data_abertura)
                VALUES (:solicitante, :setor, :titulo, :descricao, :prioridade, :status, :data_abertura)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':solicitante' => $solicitante,
            ':setor' => $setor,
            ':titulo' => $titulo,
            ':descricao' => $descricao,
            ':prioridade' => $prioridade,
            ':status' => 'aberto',
            ':data_abertura' => $dataFormatada
        ]);
        $sucesso = true;
    } catch (PDOException $e) {
        $erro = 'Erro ao salvar chamado: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do Cadastro — Code Arena Suporte</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="topo">
            <h1>CODE ARENA — Chamados Técnicos</h1>
        </div>

        <?php if ($sucesso): ?>
            <div class="alerta alerta-sucesso">
                Chamado cadastrado com sucesso! Status inicial: <span class="badge status-aberto">aberto</span>
            </div>
        <?php else: ?>
            <div class="alerta alerta-erro">
                <?= htmlspecialchars($erro) ?>
            </div>
        <?php endif; ?>

        <div class="nav-botoes">
            <a href="index.html" class="btn">+ Novo Chamado</a>
            <a href="listar_chamados.php" class="btn btn-secundario">Ver Chamados</a>
        </div>
    </div>
</body>
</html>
