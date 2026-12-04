<?php
// VIEW protegida: só administrador. Gerenciar usuários.
// Atenção: este arquivo precisa começar com <?php na linha 1, sem nada antes.
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: Login.php');
    exit;
}

require_once __DIR__ . '/../Controller/AdminController.php';

$controller = new AdminController();
$usuarioId  = $_SESSION['usuario_id'];
$tipo       = $_SESSION['usuario_tipo'];

if (!$controller->ehAdmin($tipo)) {
    header('Location: Painel.php');
    exit;
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao   = $_POST['acao'] ?? '';
    $alvoId = (int) ($_POST['usuario'] ?? 0);

    if ($acao === 'criar') {
        $resultado = $controller->criarUsuario($_POST, $tipo);
    } elseif ($acao === 'redefinir') {
        $resultado = $controller->redefinirSenha($alvoId, $tipo);
    } elseif ($acao === 'tipo') {
        $resultado = $controller->alterarTipo($alvoId, $_POST['tipo'] ?? '', $usuarioId, $tipo);
    } elseif ($acao === 'ativar') {
        $resultado = $controller->alterarAtivo($alvoId, true, $usuarioId, $tipo);
    } elseif ($acao === 'desativar') {
        $resultado = $controller->alterarAtivo($alvoId, false, $usuarioId, $tipo);
    } else {
        $resultado = ['sucesso' => false, 'erros' => ['Ação inválida.']];
    }

    if ($resultado['sucesso']) {
        // Senha temporária: aparece uma única vez (PRG via sessão), nunca na URL.
        if (isset($resultado['senha'])) {
            $_SESSION['senha_temporaria'] = [
                'nome' => $resultado['nome'], 'email' => $resultado['email'], 'senha' => $resultado['senha'],
            ];
        }
        header('Location: AdminUsuarios.php?ok=1');
        exit;
    }

    $erros = $resultado['erros'];
}

$temporaria = $_SESSION['senha_temporaria'] ?? null;
unset($_SESSION['senha_temporaria']);

$usuarios = $controller->listarUsuarios($tipo);

$rotulos = [
    'usuario'       => 'Usuário',
    'tecnico'       => 'Técnico',
    'administrador' => 'Administrador',
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar usuários</title>
    <link rel="stylesheet" href="../public/Style.css">
</head>
<body>
    <p>
        Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?> |
        <a href="Painel.php">Painel</a> |
        <a href="AdminCategorias.php">Categorias</a> |
        <a href="AdminSetores.php">Setores</a> |
        <a href="Logout.php">Sair</a>
    </p>

    <h1>Gerenciar usuários</h1>

    <?php if ($temporaria): ?>
        <div>
            <p><strong>Senha temporária de <?= htmlspecialchars($temporaria['nome']) ?>
            (<?= htmlspecialchars($temporaria['email']) ?>):</strong>
            <code><?= htmlspecialchars($temporaria['senha']) ?></code></p>
            <p>Anote e entregue à pessoa agora: ela não será mostrada de novo.
            No primeiro acesso a pessoa escolhe a própria senha.</p>
        </div>
    <?php endif; ?>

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

    <h2>Cadastrar novo usuário</h2>
    <form method="post" action="">
        <input type="hidden" name="acao" value="criar">
        <p><label>Nome <input type="text" name="nome" required></label></p>
        <p><label>E-mail <input type="email" name="email" required></label></p>
        <p>
            <label>Tipo
                <select name="tipo">
                    <?php foreach ($rotulos as $valor => $rotulo): ?>
                        <option value="<?= $valor ?>"><?= $rotulo ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <button type="submit">Cadastrar e gerar senha temporária</button>
    </form>

    <h2>Usuários cadastrados</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Nº</th>
                <th>Nome</th>
                <th>E-mail</th>
                
                <th>Tipo</th>
                <th>Situação</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
                <?php $ehVoce = (int) $u['id_pk'] === (int) $usuarioId; ?>
                <tr>
                    <td><?= (int) $u['id_pk'] ?></td>
                    <td><?= htmlspecialchars($u['nome']) ?><?= $ehVoce ? ' (você)' : '' ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    
                    <td><?= htmlspecialchars($rotulos[$u['tipo']] ?? $u['tipo']) ?></td>
                    <td>
                        <?= (int) $u['ativo'] === 1 ? 'Ativo' : 'Desativado' ?>
                        <?php if (!empty($u['senha_solicitada_em'])): ?>
                            <br><strong>Pediu nova senha em <?= htmlspecialchars(date('d/m/Y H:i', strtotime($u['senha_solicitada_em']))) ?></strong>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($ehVoce): ?>
                            —
                        <?php else: ?>
                            <form method="post" action="" onsubmit="return confirm('Gerar nova senha temporária para este usuário?');">
                                <input type="hidden" name="acao" value="redefinir">
                                <input type="hidden" name="usuario" value="<?= (int) $u['id_pk'] ?>">
                                <button type="submit">Redefinir senha</button>
                            </form>

                            <form method="post" action="">
                                <input type="hidden" name="acao" value="tipo">
                                <input type="hidden" name="usuario" value="<?= (int) $u['id_pk'] ?>">
                                <select name="tipo">
                                    <?php foreach ($rotulos as $valor => $rotulo): ?>
                                        <option value="<?= $valor ?>" <?= $u['tipo'] === $valor ? 'selected' : '' ?>>
                                            <?= $rotulo ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit">Salvar tipo</button>
                            </form>

                            <form method="post" action="">
                                <input type="hidden" name="usuario" value="<?= (int) $u['id_pk'] ?>">
                                <?php if ((int) $u['ativo'] === 1): ?>
                                    <input type="hidden" name="acao" value="desativar">
                                    <button type="submit">Desativar</button>
                                <?php else: ?>
                                    <input type="hidden" name="acao" value="ativar">
                                    <button type="submit">Reativar</button>
                                <?php endif; ?>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>