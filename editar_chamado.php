<?php
require_once 'conexao.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $solicitante = trim($_POST['solicitante'] ?? '');
    $setor = trim($_POST['setor'] ?? '');
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $prioridade = trim($_POST['prioridade'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $dataAbertura = trim($_POST['data_abertura'] ?? '');

    $dataObj = DateTime::createFromFormat('Y-m-d', $dataAbertura);
    $ano = $dataObj ? (int) $dataObj->format('Y') : 0;

    if (!$id || $id <= 0) {
        $erro = 'ID de chamado inválido.';
    } elseif ($solicitante === '' || $setor === '' || $titulo === '' || $descricao === '' || $prioridade === '' || $status === '' || $dataAbertura === '') {
        $erro = 'Preencha todos os campos obrigatórios.';
    } elseif (!in_array($prioridade, ['baixa', 'media', 'alta'], true)) {
        $erro = 'Prioridade inválida.';
    } elseif (!in_array($status, ['aberto', 'em andamento', 'concluido'], true)) {
        $erro = 'Status inválido.';
    } elseif (!$dataObj || $dataObj->format('Y-m-d') !== $dataAbertura || $ano < 2000 || $ano > 2100) {
        $erro = 'Data de abertura inválida.';
    } else {
        $sql = "UPDATE chamados
                SET solicitante = :solicitante,
                    setor = :setor,
                    titulo = :titulo,
                    descricao = :descricao,
                    prioridade = :prioridade,
                    status = :status,
                    data_abertura = :data_abertura
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':solicitante' => $solicitante,
            ':setor' => $setor,
            ':titulo' => $titulo,
            ':descricao' => $descricao,
            ':prioridade' => $prioridade,
            ':status' => $status,
            ':data_abertura' => $dataAbertura,
            ':id' => $id
        ]);

        header('Location: listar_chamados.php?msg=editado');
        exit;
    }
}

$idConsulta = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$idConsulta || $idConsulta <= 0) {
    header('Location: listar_chamados.php?msg=erro');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM chamados WHERE id = :id");
$stmt->execute([':id' => $idConsulta]);
$chamado = $stmt->fetch();

if (!$chamado) {
    header('Location: listar_chamados.php?msg=erro');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Chamado #<?= htmlspecialchars((string) $chamado['id']) ?> — Code Arena Suporte</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="topo">
            <div>
                <h1>Editar Chamado #<?= htmlspecialchars((string) $chamado['id']) ?></h1>
                <p class="subtitulo">RF03: Alterar informações, prioridade e status</p>
            </div>
            <div class="nav-botoes">
                <a href="listar_chamados.php" class="btn btn-secundario">Voltar para Lista</a>
            </div>
        </div>

        <?php if ($erro !== ''): ?>
            <div class="alerta alerta-erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="editar_chamado.php" method="POST" class="form-validar-chamado" novalidate>
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $chamado['id']) ?>">

            <div class="campo">
                <label for="solicitante">Nome do solicitante:</label>
                <input type="text" name="solicitante" id="solicitante" maxlength="100" data-obrigatorio="true" value="<?= htmlspecialchars($chamado['solicitante']) ?>" required>
            </div>

            <div class="campo">
                <label for="setor">Setor:</label>
                <input type="text" name="setor" id="setor" maxlength="100" data-obrigatorio="true" value="<?= htmlspecialchars($chamado['setor']) ?>" required>
            </div>

            <div class="campo">
                <label for="titulo">Título do chamado:</label>
                <input type="text" name="titulo" id="titulo" maxlength="150" data-obrigatorio="true" value="<?= htmlspecialchars($chamado['titulo']) ?>" required>
            </div>

            <div class="campo">
                <label for="descricao">Descrição do problema:</label>
                <textarea name="descricao" id="descricao" rows="4" data-obrigatorio="true" required><?= htmlspecialchars($chamado['descricao']) ?></textarea>
            </div>

            <div class="campo">
                <label for="prioridade">Prioridade:</label>
                <select name="prioridade" id="prioridade" data-obrigatorio="true" required>
                    <option value="baixa" <?= $chamado['prioridade'] === 'baixa' ? 'selected' : '' ?>>Baixa</option>
                    <option value="media" <?= $chamado['prioridade'] === 'media' ? 'selected' : '' ?>>Média</option>
                    <option value="alta" <?= $chamado['prioridade'] === 'alta' ? 'selected' : '' ?>>Alta</option>
                </select>
            </div>

            <div class="campo">
                <label for="status">Status:</label>
                <select name="status" id="status" data-obrigatorio="true" required>
                    <option value="aberto" <?= $chamado['status'] === 'aberto' ? 'selected' : '' ?>>aberto</option>
                    <option value="em andamento" <?= $chamado['status'] === 'em andamento' ? 'selected' : '' ?>>em andamento</option>
                    <option value="concluido" <?= $chamado['status'] === 'concluido' ? 'selected' : '' ?>>concluido</option>
                </select>
            </div>

            <div class="campo">
                <label for="data_abertura">Data de abertura:</label>
                <input type="date" name="data_abertura" id="data_abertura" data-obrigatorio="true" value="<?= htmlspecialchars($chamado['data_abertura']) ?>" required>
            </div>

            <div class="nav-botoes">
                <button type="submit" class="btn">Salvar Alterações</button>
                <a href="listar_chamados.php" class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
    </div>

    <script src="validacao.js"></script>
</body>
</html>
