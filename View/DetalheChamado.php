<?php
// VIEW protegida: detalhes de um chamado e conversa (comentários).
// Atenção: este arquivo precisa começar com <?php na linha 1, sem nada antes.
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: Login.php');
    exit;
}

require_once __DIR__ . '/../Controller/ChamadoController.php';
require_once __DIR__ . '/../Controller/ComentarioController.php';

$usuarioId = $_SESSION['usuario_id'];
$tipo      = $_SESSION['usuario_tipo'];
$chamadoId = (int) ($_GET['id'] ?? 0);

$chamadoController    = new ChamadoController();
$comentarioController = new ComentarioController();

// Se o chamado não existe, ou não é seu e você não é técnico, volta para o painel
$info = $chamadoController->detalhar($chamadoId, $usuarioId, $tipo);
if ($info === null) {
    header('Location: Painel.php');
    exit;
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = $comentarioController->comentar($_POST, $chamadoId, $usuarioId, $tipo);

    if ($resultado['sucesso']) {
        // Redireciona para que atualizar a página (F5) não envie o comentário de novo
        header('Location: DetalheChamado.php?id=' . $chamadoId . '&ok=1');
        exit;
    }

    $erros = $resultado['erros'];
}

$chamado      = $info['chamado'];
$podeComentar = $info['pode_comentar'];
$comentarios  = $comentarioController->listar($chamadoId);

$rotulos = [
    'aberto'       => 'Aberto',
    'em_andamento' => 'Em andamento',
    'resolvido'    => 'Resolvido',
    'fechado'      => 'Fechado',
];

// Técnicos voltam para a lista de atendimento; usuários, para os seus chamados
$voltar = $chamadoController->podeAtender($tipo) ? 'Tecnico.php' : 'AbrirChamado.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chamado nº <?= (int) $chamado['id_pk'] ?></title>
    <link rel="stylesheet" href="../public/Style.css">
</head>
<body>
    <p>
        Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?> |
        <a href="Painel.php">Painel</a> |
        <a href="<?= $voltar ?>">Voltar para a lista</a> |
        <a href="Logout.php">Sair</a>
    </p>

    <h1>Chamado nº <?= (int) $chamado['id_pk'] ?>: <?= htmlspecialchars($chamado['titulo']) ?></h1>

    <ul>
        <li><strong>Solicitante:</strong> <?= htmlspecialchars($chamado['solicitante']) ?></li>
        <li><strong>Setor:</strong> <?= htmlspecialchars($chamado['setor'] ?? 'Não informado') ?></li>
        <li><strong>Tipo do problema:</strong> <?= htmlspecialchars($chamado['categoria']) ?></li>
        <li><strong>Prioridade:</strong> <?= htmlspecialchars($chamado['prioridade']) ?></li>
        <li><strong>Status:</strong> <?= htmlspecialchars($rotulos[$chamado['status']] ?? $chamado['status']) ?></li>
        <li><strong>Técnico responsável:</strong>
            <?= $chamado['tecnico'] !== null ? htmlspecialchars($chamado['tecnico']) : 'Ainda não atribuído' ?>
        </li>
        <li><strong>Aberto em:</strong> <?= date('d/m/Y H:i', strtotime($chamado['data_abertura'])) ?></li>
        <?php if ($chamado['data_fechamento'] !== null): ?>
            <li><strong>Encerrado em:</strong> <?= date('d/m/Y H:i', strtotime($chamado['data_fechamento'])) ?></li>
        <?php endif; ?>
    </ul>

    <h2>Descrição do problema</h2>
    <p><?= nl2br(htmlspecialchars($chamado['descricao'])) ?></p>

    <h2>Comentários</h2>

    <?php if (isset($_GET['ok'])): ?>
        <p><strong>Comentário enviado!</strong></p>
    <?php endif; ?>

    <?php if (empty($comentarios)): ?>
        <p>Ainda não há comentários neste chamado.</p>
    <?php else: ?>
        <?php foreach ($comentarios as $cm): ?>
            <div>
                <p>
                    <strong><?= htmlspecialchars($cm['nome']) ?></strong>
                    <?= $cm['tipo'] !== 'usuario' ? '(' . htmlspecialchars($cm['tipo']) . ')' : '' ?>
                    em <?= date('d/m/Y H:i', strtotime($cm['data'])) ?>
                </p>
                <p><?= nl2br(htmlspecialchars($cm['mensagem'])) ?></p>
                <hr>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (!empty($erros)): ?>
        <ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= htmlspecialchars($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($podeComentar): ?>
        <form method="post" action="">
            <p>
                <label for="mensagem">Novo comentário</label><br>
                <textarea id="mensagem" name="mensagem" rows="4" cols="50" maxlength="2000"></textarea>
            </p>
            <button type="submit">Enviar comentário</button>
        </form>
    <?php elseif ($chamado['status'] === 'fechado'): ?>
        <p>Este chamado está fechado e não aceita novos comentários.</p>
    <?php else: ?>
        <p>Você pode ler este chamado, mas só o solicitante e o técnico responsável podem comentar.</p>
    <?php endif; ?>
</body>
</html>