<?php
// VIEW protegida: só entra quem está logado.
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: Login.php');
    exit;
}

$nome = $_SESSION['usuario_nome'];
$tipo = $_SESSION['usuario_tipo'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel</title>
    <link rel="stylesheet" href="../public/Style.css">
</head>
<body>
    <h1>Olá, <?= htmlspecialchars($nome) ?>!</h1>
    <p>Você entrou como: <strong><?= htmlspecialchars($tipo) ?></strong></p>

    <ul>
        <li><a href="AbrirChamado.php">Abrir chamado / Meus chamados</a></li>
        <?php if (in_array($tipo, ['tecnico', 'administrador'], true)): ?>
            <li><a href="Tecnico.php">Atendimento de chamados</a></li>
        <?php endif; ?>
        <?php if ($tipo === 'administrador'): ?>
            <li><a href="AdminUsuarios.php">Gerenciar usuários</a></li>
            <li><a href="AdminCategorias.php">Gerenciar categorias</a></li>
            <li><a href="AdminSetores.php">Gerenciar setores</a></li>
        <?php endif; ?>
    </ul>

    <p><a href="Logout.php">Sair</a></p>
</body>
</html>