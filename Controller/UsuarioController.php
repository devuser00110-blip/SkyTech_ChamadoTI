<?php

require_once __DIR__ . '/../Model/Usuario.class.php';
require_once __DIR__ . '/../Model/UsuarioDAO.class.php';

// CONTROLLER: recebe os dados do formulário, valida e decide o que fazer.
// Não existe mais cadastro público: quem cria contas é o administrador
// (AdminController::criarUsuario). Aqui ficam login e recuperação de senha.
class UsuarioController
{
    // Confere e-mail e senha. Se estiverem certos, abre a sessão do usuário.
    // Devolve ['sucesso' => true/false, 'erros' => [...]] e, quando a senha é
    // temporária, também 'trocar' => true (a pessoa precisa escolher uma nova).
    public function login(array $dados): array
    {
        $email = trim($dados['email'] ?? '');
        $senha = $dados['senha'] ?? '';

        if ($email === '' || $senha === '') {
            return ['sucesso' => false, 'erros' => ['Informe o e-mail e a senha.']];
        }

        $dao = new UsuarioDAO();
        $usuario = $dao->buscarPorEmail($email);

        // Mensagem igual para e-mail errado e senha errada, de propósito:
        // assim ninguém descobre quais e-mails existem no sistema.
        if (!$usuario || !password_verify($senha, $usuario['senha'])) {
            return ['sucesso' => false, 'erros' => ['E-mail ou senha incorretos.']];
        }

        if ((int) $usuario['ativo'] !== 1) {
            return ['sucesso' => false, 'erros' => ['Sua conta está desativada. Procure o administrador.']];
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_regenerate_id(true);

        // Senha temporária: ainda NÃO entra no sistema. Guarda só o id para a
        // tela de troca de senha; sem usuario_id nenhuma outra tela abre.
        if ((int) $usuario['trocar_senha'] === 1) {
            $_SESSION['trocar_senha_id'] = $usuario['id_pk'];
            return ['sucesso' => true, 'trocar' => true, 'erros' => []];
        }

        $_SESSION['usuario_id']   = $usuario['id_pk'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_tipo'] = $usuario['tipo'];

        return ['sucesso' => true, 'trocar' => false, 'erros' => []];
    }

    // "Esqueci minha senha": avisa o administrador. A resposta é sempre a mesma,
    // exista o e-mail ou não, para não revelar quem tem conta.
    public function solicitarRecuperacao($email): array
    {
        $email = trim((string) $email);

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['sucesso' => false, 'erros' => ['Informe um e-mail válido.']];
        }

        (new UsuarioDAO())->registrarSolicitacaoSenha($email);

        return ['sucesso' => true, 'erros' => []];
    }

    // Tela de troca obrigatória: a pessoa entrou com a senha temporária e escolhe a sua.
    public function trocarSenha($id, $nova, $confirmar): array
    {
        $erros = [];

        if ($nova === '') {
            $erros[] = 'Informe a nova senha.';
        } elseif (strlen($nova) < 6) {
            $erros[] = 'A senha deve ter pelo menos 6 caracteres.';
        }

        if ($nova !== $confirmar) {
            $erros[] = 'A confirmação da senha não confere.';
        }

        $dao  = new UsuarioDAO();
        $hash = $dao->buscarHashPorId((int) $id);

        if (!$erros && $hash && password_verify($nova, $hash)) {
            $erros[] = 'Escolha uma senha diferente da temporária.';
        }

        if ($erros) {
            return ['sucesso' => false, 'erros' => $erros];
        }

        if (!$dao->atualizarSenha((int) $id, password_hash($nova, PASSWORD_DEFAULT))) {
            return ['sucesso' => false, 'erros' => ['Não foi possível salvar a senha. Tente novamente.']];
        }

        $usuario = $dao->buscarPorId((int) $id);

        session_regenerate_id(true);
        unset($_SESSION['trocar_senha_id']);
        $_SESSION['usuario_id']   = $usuario['id_pk'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_tipo'] = $usuario['tipo'];

        return ['sucesso' => true, 'erros' => []];
    }
}