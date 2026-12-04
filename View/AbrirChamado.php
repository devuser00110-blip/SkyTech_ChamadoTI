<?php
// VIEW protegida: só entra quem está logado.
// Atenção: este arquivo precisa começar com <?php na linha 1, sem nada antes,
// por causa do session_start() e do redirecionamento (header).
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: Login.php');
    exit;
}

require_once __DIR__ . '/../Controller/ChamadoController.php';

$controller = new ChamadoController();
$erros      = [];
$titulo     = '';
$descricao  = '';
$categoria  = '';
$setor      = '';
$prioridade = 'media';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = $controller->abrir($_POST, $_SESSION['usuario_id']);

    if ($resultado['sucesso']) {
        // Redireciona para limpar o formulário. Assim, se a pessoa atualizar
        // a página (F5), o chamado não é enviado de novo.
        header('Location: AbrirChamado.php?ok=1');
        exit;
    }

    $erros      = $resultado['erros'];
    $titulo     = $_POST['titulo'] ?? '';
    $descricao  = $_POST['descricao'] ?? '';
    $categoria  = $_POST['categoria'] ?? '';
    $setor      = $_POST['setor'] ?? '';
    $prioridade = $_POST['prioridade'] ?? 'media';
}

$categorias = $controller->listarCategorias();
$setores    = $controller->listarSetores();
$chamados   = $controller->listarMeus($_SESSION['usuario_id']);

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
    <title>Abrir chamado</title>
    <link rel="stylesheet" href="../public/Style.css">
</head>
<body>
    <p>
        Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?> |
        <a href="Painel.php">Painel</a> |
        <a href="Logout.php">Sair</a>
    </p>

    <h1>Abrir chamado</h1>

    <?php if (isset($_GET['ok'])): ?>
        <p><strong>Chamado aberto com sucesso!</strong></p>
    <?php endif; ?>

    <?php if (!empty($erros)): ?>
        <ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= htmlspecialchars($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="">
        <p>
            <label for="categoria">Tipo do problema</label><br>
            <select id="categoria" name="categoria">
                <option value="">Selecione...</option>
                <?php foreach ($categorias as $item): ?>
                    <option value="<?= (int) $item['id_pk'] ?>"
                        <?= ((string) $item['id_pk'] === (string) $categoria) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($item['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="setor">Setor</label><br>
            <select id="setor" name="setor">
                <option value="">Selecione...</option>
                <?php foreach ($setores as $item): ?>
                    <option value="<?= (int) $item['id_pk'] ?>"
                        <?= ((string) $item['id_pk'] === (string) $setor) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($item['nome']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="titulo">Título</label><br>
            <input type="text" id="titulo" name="titulo" maxlength="150"
                   value="<?= htmlspecialchars($titulo) ?>">
        </p>
        <p>
            <label for="prioridade">Prioridade</label><br>
            <select id="prioridade" name="prioridade">
                <option value="baixa" <?= $prioridade === 'baixa' ? 'selected' : '' ?>>Baixa</option>
                <option value="media" <?= $prioridade === 'media' ? 'selected' : '' ?>>Média</option>
                <option value="alta" <?= $prioridade === 'alta' ? 'selected' : '' ?>>Alta</option>
            </select>
        </p>
        <p>
            <label for="descricao">Descreva o problema</label><br>
            <textarea id="descricao" name="descricao" rows="6" cols="50"><?= htmlspecialchars($descricao) ?></textarea>
        </p>
        <button type="submit">Abrir chamado</button>
    </form>

    <h2>Meus chamados</h2>

    <?php if (empty($chamados)): ?>
        <p>Você ainda não abriu nenhum chamado.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Nº</th>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th>Prioridade</th>
                    <th>Status</th>
                    <th>Aberto em</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($chamados as $c): ?>
                    <tr>
                        <td><?= (int) $c['id_pk'] ?></td>
                        <td>
                            <a href="DetalheChamado.php?id=<?= (int) $c['id_pk'] ?>">
                                <?= htmlspecialchars($c['titulo']) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($c['categoria']) ?></td>
                        <td><?= htmlspecialchars($c['prioridade']) ?></td>
                        <td><?= htmlspecialchars($rotulos[$c['status']] ?? $c['status']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($c['data_abertura'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>