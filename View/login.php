<?php
// VIEW: tela de login. A lógica fica no Controller.
// Atenção: este arquivo precisa começar com <?php na linha 1, sem nada antes,
// porque o redirecionamento (header) só funciona se nada foi enviado ao navegador.
require_once __DIR__ . '/../Controller/UsuarioController.php';

$erros = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new UsuarioController();
    $resultado  = $controller->login($_POST);

    if ($resultado['sucesso']) {
        // Login certo: vai para a página inicial do sistema
        header('Location: ' . (!empty($resultado['trocar']) ? 'TrocarSenha.php' : 'Painel.php'));
        exit;
    }

    $erros = $resultado['erros'];
    $email = $_POST['email'] ?? '';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../public/Style.css">
</head>
<body>
    <img class="logo" src="../public/img/logo.svg" alt="SkyTech">
    <h1>Entrar no sistema</h1>

    <?php if (!empty($erros)): ?>
        <ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= htmlspecialchars($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="">
        <p>
            <label for="email">E-mail</label><br>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
        </p>
        <p>
            <label for="senha">Senha</label><br>
            <input type="password" id="senha" name="senha">
        </p>
        <button type="submit">Entrar</button>
    </form>

    <p><a href="EsqueciSenha.php">Esqueci minha senha</a></p>
    <p><small>Não tem acesso? Peça ao administrador para cadastrar você.</small></p>
</body>
</html>