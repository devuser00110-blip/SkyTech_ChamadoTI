<?php
// VIEW protegida: só técnicos e administradores.
// Atenção: este arquivo precisa começar com <?php na linha 1, sem nada antes.
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: Login.php');
    exit;
}

require_once __DIR__ . '/../Controller/ChamadoController.php';

$controller = new ChamadoController();
$usuarioId  = $_SESSION['usuario_id'];
$tipo       = $_SESSION['usuario_tipo'];

// Quem não é técnico nem administrador volta para o painel
if (!$controller->podeAtender($tipo)) {
    header('Location: Painel.php');
    exit;
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao      = $_POST['acao'] ?? '';
    $chamadoId = (int) ($_POST['chamado'] ?? 0);

    if ($acao === 'assumir') {
        $resultado = $controller->assumir($chamadoId, $usuarioId, $tipo);
    } elseif ($acao === 'status') {
        $resultado = $controller->atualizarStatus($chamadoId, $_POST['status'] ?? '', $usuarioId, $tipo);
    } else {
        $resultado = ['sucesso' => false, 'erros' => ['Ação inválida.']];
    }

    if ($resultado['sucesso']) {
        // Redireciona para que atualizar a página (F5) não repita a ação
        header('Location: Tecnico.php?ok=1');
        exit;
    }

    $erros = $resultado['erros'];
}

$chamados = $controller->listarTodos($tipo);

$rotulos = [
    'aberto'       => 'Aberto',
    'em_andamento' => 'Em andamento',
    'resolvido'    => 'Resolvido',
    'fechado'      => 'Fechado',
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atendimento de chamados</title>
    <link rel="stylesheet" href="../public/Style.css">
</head>
<body>
    <p>
        Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?> |
        <a href="Painel.php">Painel</a> |
        <a href="Logout.php">Sair</a>
    </p>

    <h1>Atendimento de chamados</h1>

    <?php if (isset($_GET['ok'])): ?>
        <p><strong>Chamado atualizado com sucesso!</strong></p>
    <?php endif; ?>

    <?php if (!empty($erros)): ?>
        <ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= htmlspecialchars($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (empty($chamados)): ?>
        <p>Nenhum chamado cadastrado.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Nº</th>
                    <th>Título</th>
                    <th>Solicitante</th>
                    <th>Setor</th>
                    <th>Tipo</th>
                    <th>Prioridade</th>
                    <th>Status</th>
                    <th>Técnico</th>
                    <th>Aberto em</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($chamados as $c): ?>
                    <tr>
                        <td><?= (int) $c['id_pk'] ?></td>
                        <td>
                            <a href="DetalheChamado.php?id=<?= (int) $c['id_pk'] ?>"><?= htmlspecialchars($c['titulo']) ?></a>
                            <details>
                                <summary>Ver descrição</summary>
                                <?= nl2br(htmlspecialchars($c['descricao'])) ?>
                            </details>
                        </td>
                        <td><?= htmlspecialchars($c['solicitante']) ?></td>
                        <td><?= htmlspecialchars($c['setor'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($c['categoria']) ?></td>
                        <td><?= htmlspecialchars($c['prioridade']) ?></td>
                        <td><?= htmlspecialchars($rotulos[$c['status']] ?? $c['status']) ?></td>
                        <td><?= $c['tecnico'] !== null ? htmlspecialchars($c['tecnico']) : '—' ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($c['data_abertura'])) ?></td>
                        <td>
                            <?php if ($c['tecnico_fk'] === null): ?>
                                <form method="post" action="">
                                    <input type="hidden" name="acao" value="assumir">
                                    <input type="hidden" name="chamado" value="<?= (int) $c['id_pk'] ?>">
                                    <button type="submit">Assumir</button>
                                </form>
                            <?php elseif ((int) $c['tecnico_fk'] === (int) $usuarioId): ?>
                                <form method="post" action="">
                                    <input type="hidden" name="acao" value="status">
                                    <input type="hidden" name="chamado" value="<?= (int) $c['id_pk'] ?>">
                                    <select name="status">
                                        <?php foreach (['em_andamento', 'resolvido', 'fechado'] as $opcao): ?>
                                            <option value="<?= $opcao ?>" <?= $c['status'] === $opcao ? 'selected' : '' ?>>
                                                <?= $rotulos[$opcao] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit">Salvar</button>
                                </form>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>