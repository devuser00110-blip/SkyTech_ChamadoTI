<?php
// VIEW: troca obrigatória da senha temporária (primeiro acesso ou após redefinição).
session_start();

if (!isset($_SESSION['trocar_senha_id'])) {
    header('Location: Login.php');
    exit;
}

require_once __DIR__ . '/../Controller/UsuarioController.php';

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = (new UsuarioController())->trocarSenha(
        $_SESSION['trocar_senha_id'],
        $_POST['senha'] ?? '',
        $_POST['confirmar_senha'] ?? ''
    );

    if ($resultado['sucesso']) {
        header('Location: Painel.php');
        exit;
    }
    $erros = $resultado['erros'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolha sua senha</title>
    <link rel="stylesheet" href="../public/Style.css">
</head>
<body>
    <img class="logo" src="../public/img/logo.svg" alt="SkyTech">
    <h1>Escolha sua nova senha</h1>
    <p>Você entrou com uma senha temporária. Defina agora a sua senha para continuar.</p>

    <?php if (!empty($erros)): ?>
        <ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= htmlspecialchars($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="">
        <p>
            <label for="senha">Nova senha</label><br>
            <input type="password" id="senha" name="senha" minlength="6" required>
        </p>
        <p>
            <label for="confirmar_senha">Confirmar nova senha</label><br>
            <input type="password" id="confirmar_senha" name="confirmar_senha" minlength="6" required>
        </p>
        <button type="submit">Salvar e entrar</button>
    </form>
    <p><a href="Logout.php">Cancelar</a></p>
</body>
</html>