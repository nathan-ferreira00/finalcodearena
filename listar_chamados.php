<?php
require_once 'conexao.php';

// Contadores gerais por status
$contadores = [
    'aberto' => 0,
    'em andamento' => 0,
    'concluido' => 0
];

$stmtCont = $pdo->query("SELECT status, COUNT(*) AS total FROM chamados GROUP BY status");
foreach ($stmtCont->fetchAll() as $linha) {
    $st = (string) $linha['status'];
    if (isset($contadores[$st])) {
        $contadores[$st] = (int) $linha['total'];
    }
}

// Filtros via GET
$buscaSolicitante = trim($_GET['solicitante'] ?? '');
$filtroPrioridade = trim($_GET['prioridade'] ?? '');
$filtroStatus = trim($_GET['status'] ?? '');

$where = [];
$params = [];

if ($buscaSolicitante !== '') {
    $where[] = "solicitante LIKE :solicitante";
    $params[':solicitante'] = '%' . $buscaSolicitante . '%';
}

if (in_array($filtroPrioridade, ['baixa', 'media', 'alta'], true)) {
    $where[] = "prioridade = :prioridade";
    $params[':prioridade'] = $filtroPrioridade;
}

if (in_array($filtroStatus, ['aberto', 'em andamento', 'concluido'], true)) {
    $where[] = "status = :status";
    $params[':status'] = $filtroStatus;
}

$sql = "SELECT id, solicitante, setor, titulo, descricao, prioridade, status, data_abertura
        FROM chamados";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$chamados = $stmt->fetchAll();

$msg = $_GET['msg'] ?? '';
$opcoesStatus = ['aberto', 'em andamento', 'concluido'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chamados Cadastrados — Code Arena Suporte</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="topo">
            <div>
                <h1>CODE ARENA — Chamados Cadastrados</h1>
                <p class="subtitulo">Gerenciamento completo de chamados técnicos</p>
            </div>
            <div class="nav-botoes">
                <a href="index.html" class="btn">+ Novo Chamado</a>
            </div>
        </div>

        <div class="resumo-grid">
            <div class="card-resumo">
                <span>Abertos</span>
                <strong><?= $contadores['aberto'] ?></strong>
            </div>
            <div class="card-resumo">
                <span>Em andamento</span>
                <strong><?= $contadores['em andamento'] ?></strong>
            </div>
            <div class="card-resumo">
                <span>Concluídos</span>
                <strong><?= $contadores['concluido'] ?></strong>
            </div>
        </div>

        <form action="listar_chamados.php" method="GET" class="filtros-box">
            <div class="campo" style="margin-bottom: 0;">
                <label for="filtro-solicitante">Buscar por solicitante:</label>
                <input type="text" id="filtro-solicitante" name="solicitante" value="<?= htmlspecialchars($buscaSolicitante) ?>" placeholder="Ex.: João Silva">
            </div>

            <div class="campo" style="margin-bottom: 0;">
                <label for="filtro-prioridade">Prioridade:</label>
                <select id="filtro-prioridade" name="prioridade">
                    <option value="">Todas</option>
                    <option value="baixa" <?= $filtroPrioridade === 'baixa' ? 'selected' : '' ?>>Baixa</option>
                    <option value="media" <?= $filtroPrioridade === 'media' ? 'selected' : '' ?>>Média</option>
                    <option value="alta" <?= $filtroPrioridade === 'alta' ? 'selected' : '' ?>>Alta</option>
                </select>
            </div>

            <div class="campo" style="margin-bottom: 0;">
                <label for="filtro-status">Status:</label>
                <select id="filtro-status" name="status">
                    <option value="">Todos</option>
                    <option value="aberto" <?= $filtroStatus === 'aberto' ? 'selected' : '' ?>>aberto</option>
                    <option value="em andamento" <?= $filtroStatus === 'em andamento' ? 'selected' : '' ?>>em andamento</option>
                    <option value="concluido" <?= $filtroStatus === 'concluido' ? 'selected' : '' ?>>concluido</option>
                </select>
            </div>

            <div class="nav-botoes">
                <button type="submit" class="btn">Filtrar</button>
                <a href="listar_chamados.php" class="btn btn-secundario">Limpar</a>
            </div>
        </form>

        <?php if ($msg === 'editado'): ?>
            <div class="alerta alerta-sucesso">Chamado atualizado com sucesso!</div>
        <?php elseif ($msg === 'excluido'): ?>
            <div class="alerta alerta-sucesso">Chamado excluído com sucesso!</div>
        <?php elseif ($msg === 'erro'): ?>
            <div class="alerta alerta-erro">Ocorreu um erro ao processar a solicitação.</div>
        <?php endif; ?>

        <?php if (empty($chamados)): ?>
            <p>Nenhum chamado encontrado com os critérios atuais.</p>
        <?php else: ?>
            <div class="tabela-responsiva">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Solicitante</th>
                            <th>Setor</th>
                            <th>Título</th>
                            <th>Descrição</th>
                            <th>Prioridade</th>
                            <th>Status</th>
                            <th>Data Abertura</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($chamados as $chamado): ?>
                            <?php
                            $status = (string) $chamado['status'];
                            $classeStatus = 'status-aberto';
                            if ($status === 'em andamento') {
                                $classeStatus = 'status-em-andamento';
                            } elseif ($status === 'concluido') {
                                $classeStatus = 'status-concluido';
                            }

                            $prioridade = (string) $chamado['prioridade'];
                            $classePrioridade = 'prioridade-media';
                            if ($prioridade === 'baixa') {
                                $classePrioridade = 'prioridade-baixa';
                            } elseif ($prioridade === 'alta') {
                                $classePrioridade = 'prioridade-alta';
                            }
                            ?>
                            <tr>
                                <td><?= htmlspecialchars((string) $chamado['id']) ?></td>
                                <td><?= htmlspecialchars($chamado['solicitante']) ?></td>
                                <td><?= htmlspecialchars($chamado['setor']) ?></td>
                                <td><?= htmlspecialchars($chamado['titulo']) ?></td>
                                <td><?= htmlspecialchars($chamado['descricao']) ?></td>
                                <td>
                                    <span class="badge <?= htmlspecialchars($classePrioridade) ?>">
                                        <?= htmlspecialchars($prioridade) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?= htmlspecialchars($classeStatus) ?>">
                                        <?= htmlspecialchars($status) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($chamado['data_abertura']) ?></td>
                                <td>
                                    <div class="acoes">
                                        <form action="atualizar_status.php" method="POST" style="display: flex; gap: 4px; align-items: center;">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $chamado['id']) ?>">
                                            <select name="status" style="width: auto; padding: 6px;">
                                                <?php foreach ($opcoesStatus as $opcao): ?>
                                                    <option value="<?= htmlspecialchars($opcao) ?>" <?= $status === $opcao ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($opcao) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="btn btn-secundario" style="padding: 6px 10px; font-size: 13px;">OK</button>
                                        </form>

                                        <a href="editar_chamado.php?id=<?= urlencode((string) $chamado['id']) ?>" class="btn btn-editar">
                                            Editar
                                        </a>

                                        <form action="excluir_chamado.php" method="POST" class="form-confirmar-exclusao" data-id="<?= htmlspecialchars((string) $chamado['id']) ?>">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $chamado['id']) ?>">
                                            <button type="submit" class="btn btn-excluir">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script src="validacao.js"></script>
</body>
</html>
