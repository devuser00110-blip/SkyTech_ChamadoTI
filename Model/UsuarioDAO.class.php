<?php

require_once __DIR__ . '/Conexao.class.php';

// DAO (Data Access Object): único lugar que conversa com a tabela usuario.
class UsuarioDAO
{
    // Grava um usuário no banco. Devolve true se deu certo e false se deu erro.
    public function inserir($usuario)
    {
        try {
            $sql = "INSERT INTO usuario (nome, email, senha, tipo, trocar_senha)
                    VALUES (:nome, :email, :senha, :tipo, :trocar)";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':nome', $usuario->getNome());
            $p_sql->bindValue(':email', $usuario->getEmail());
            $p_sql->bindValue(':senha', $usuario->getSenha());
            $p_sql->bindValue(':tipo', $usuario->getTipo());
            $p_sql->bindValue(':trocar', (int) $usuario->getTrocarSenha(), PDO::PARAM_INT);

            return $p_sql->execute();
        } catch (Exception $e) {
            // O motivo real vai para o log, não para a tela do usuário
            error_log('Erro ao cadastrar usuário: ' . $e->getMessage());
            return false;
        }
    }

    // Procura um usuário pelo e-mail. Devolve um array com os dados ou false.
    public function buscarPorEmail($email)
    {
        try {
            $sql = "SELECT id_pk, nome, email, senha, tipo, ativo, trocar_senha FROM usuario WHERE email = :email";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':email', $email);
            $p_sql->execute();

            return $p_sql->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Erro ao consultar usuário: ' . $e->getMessage());
            return false;
        }
    }

    // Procura um usuário pelo número (id). Devolve um array ou false.
    public function buscarPorId($id)
    {
        try {
            $sql = "SELECT id_pk, nome, email, tipo, ativo, trocar_senha FROM usuario WHERE id_pk = :id";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':id', $id);
            $p_sql->execute();

            return $p_sql->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Erro ao consultar usuário por id: ' . $e->getMessage());
            return false;
        }
    }

    // Lista todos os usuários (sem a senha) para a tela do administrador.
    public function listarTodos()
    {
        try {
            $sql = "SELECT id_pk, nome, email, tipo, ativo, trocar_senha, senha_solicitada_em
                    FROM usuario ORDER BY nome";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->execute();

            return $p_sql->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Erro ao listar usuários: ' . $e->getMessage());
            return [];
        }
    }

    // Muda o tipo (usuario, tecnico, administrador) de um usuário.
    public function atualizarTipo($id, $tipo)
    {
        try {
            $sql = "UPDATE usuario SET tipo = :tipo WHERE id_pk = :id";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':tipo', $tipo);
            $p_sql->bindValue(':id', $id);

            return $p_sql->execute();
        } catch (Exception $e) {
            error_log('Erro ao alterar tipo do usuário: ' . $e->getMessage());
            return false;
        }
    }

    // Ativa (1) ou desativa (0) um usuário. Desativar no lugar de apagar
    // mantém o histórico de chamados e comentários.
    public function atualizarAtivo($id, $ativo)
    {
        try {
            $sql = "UPDATE usuario SET ativo = :ativo WHERE id_pk = :id";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':ativo', (int) $ativo, PDO::PARAM_INT);
            $p_sql->bindValue(':id', $id);

            return $p_sql->execute();
        } catch (Exception $e) {
            error_log('Erro ao alterar situação do usuário: ' . $e->getMessage());
            return false;
        }
    }

    // Registra que a pessoa pediu uma nova senha (o administrador vê o aviso na
    // tela de usuários). Só vale para contas ativas. Devolve true se a conta existe.
    public function registrarSolicitacaoSenha($email)
    {
        try {
            $sql = "UPDATE usuario SET senha_solicitada_em = NOW()
                    WHERE email = :email AND ativo = 1";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':email', $email);
            $p_sql->execute();

            return $p_sql->rowCount() > 0;
        } catch (Exception $e) {
            error_log('Erro ao registrar pedido de nova senha: ' . $e->getMessage());
            return false;
        }
    }

    // O administrador define uma senha temporária: grava o hash, obriga a trocar
    // no próximo login e apaga o aviso de "pediu nova senha".
    public function redefinirSenha($id, $hash)
    {
        try {
            $sql = "UPDATE usuario
                    SET senha = :senha, trocar_senha = 1, senha_solicitada_em = NULL
                    WHERE id_pk = :id";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':senha', $hash);
            $p_sql->bindValue(':id', $id);

            return $p_sql->execute();
        } catch (Exception $e) {
            error_log('Erro ao redefinir senha: ' . $e->getMessage());
            return false;
        }
    }

    // A própria pessoa escolheu a senha nova: grava o hash e libera o acesso normal.
    public function atualizarSenha($id, $hash)
    {
        try {
            $sql = "UPDATE usuario
                    SET senha = :senha, trocar_senha = 0, senha_solicitada_em = NULL
                    WHERE id_pk = :id";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':senha', $hash);
            $p_sql->bindValue(':id', $id);

            return $p_sql->execute();
        } catch (Exception $e) {
            error_log('Erro ao atualizar senha: ' . $e->getMessage());
            return false;
        }
    }

    // Devolve só o hash da senha atual (usado para impedir repetir a senha temporária).
    public function buscarHashPorId($id)
    {
        try {
            $sql = "SELECT senha FROM usuario WHERE id_pk = :id";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':id', $id);
            $p_sql->execute();

            return $p_sql->fetchColumn();
        } catch (Exception $e) {
            error_log('Erro ao consultar senha: ' . $e->getMessage());
            return false;
        }
    }
}