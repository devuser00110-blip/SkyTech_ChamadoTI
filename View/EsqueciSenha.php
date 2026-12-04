<?php
// VIEW: "Esqueci minha senha". Não há envio de e-mail: o pedido avisa o
// administrador, que gera uma senha temporária e entrega à pessoa.
require_once __DIR__ . '/../Controller/UsuarioController.php';

$erros = [];
$enviado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = (new UsuarioController())->solicitarRecuperacao($_POST['email'] ?? '');
    if ($resultado['sucesso']) {
        $enviado = true;
    } else {
        $erros = $resultado['erros'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esqueci minha senha</title>
    <link rel="stylesheet" href="../public/Style.css">
</head>
<body>
    <img class="logo" src="../public/img/logo.svg" alt="SkyTech">
    <h1>Esqueci minha senha</h1>

    <?php if ($enviado): ?>
        <p><strong>Pedido registrado.</strong> Se o e-mail estiver cadastrado, o administrador foi avisado
        e vai entregar uma senha temporária a você. No primeiro acesso você escolhe a sua nova senha.</p>
        <p><a href="Login.php">Voltar ao login</a></p>
    <?php else: ?>
        <?php if (!empty($erros)): ?>
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?= htmlspecialchars($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" action="">
            <p>
                <label for="email">E-mail cadastrado</label><br>
                <input type="email" id="email" name="email" required>
            </p>
            <button type="submit">Pedir nova senha</button>
        </form>
        <p><a href="Login.php">Voltar ao login</a></p>
    <?php endif; ?>
</body>
</html>