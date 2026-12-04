<?php
// VIEW protegida: só administrador. Gerenciar categorias.
// Atenção: este arquivo precisa começar com <?php na linha 1, sem nada antes.
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: Login.php');
    exit;
}

require_once __DIR__ . '/../Controller/AdminController.php';

$controller = new AdminController();
$tipo       = $_SESSION['usuario_tipo'];

if (!$controller->ehAdmin($tipo)) {
    header('Location: Painel.php');
    exit;
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'cadastrar') {
        $resultado = $controller->cadastrarCategoria($_POST['nome'] ?? '', $tipo);
    } elseif ($acao === 'renomear') {
        $resultado = $controller->renomearCategoria((int) ($_POST['categoria'] ?? 0), $_POST['nome'] ?? '', $tipo);
    } else {
        $resultado = ['sucesso' => false, 'erros' => ['Ação inválida.']];
    }

    if ($resultado['sucesso']) {
        header('Location: AdminCategorias.php?ok=1');
        exit;
    }

    $erros = $resultado['erros'];
}

$categorias = $controller->listarCategorias();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar categorias</title>
    <link rel="stylesheet" href="../public/Style.css">
</head>
<body>
       <img src="../public/img/logo.svg" alt="SkyTech" class="logo">
    <p>
        Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?> |
        <a href="Painel.php">Painel</a> |
        <a href="AdminUsuarios.php">Usuários</a> |
        <a href="Logout.php">Sair</a>
    </p>

    <h1>Gerenciar categorias</h1>

    <?php if (isset($_GET['ok'])): ?>
        <p><strong>Alteração salva com sucesso!</strong></p>
    <?php endif; ?>

    <?php if (!empty($erros)): ?>
        <ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= htmlspecialchars($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <h2>Nova categoria</h2>
    <form method="post" action="">
        <input type="hidden" name="acao" value="cadastrar">
        <input type="text" name="nome" maxlength="50" placeholder="Ex.: Impressora">
        <button type="submit">Cadastrar</button>
    </form>

    <h2>Categorias cadastradas</h2>
    <?php if (empty($categorias)): ?>
        <p>Nenhuma categoria cadastrada.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Nº</th>
                    <th>Nome</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categorias as $c): ?>
                    <tr>
                        <td><?= (int) $c['id_pk'] ?></td>
                        <td>
                            <form method="post" action="">
                                <input type="hidden" name="acao" value="renomear">
                                <input type="hidden" name="categoria" value="<?= (int) $c['id_pk'] ?>">
                                <input type="text" name="nome" maxlength="50"
                                       value="<?= htmlspecialchars($c['nome']) ?>">
                                <button type="submit">Renomear</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>