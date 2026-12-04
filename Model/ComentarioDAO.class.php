<?php

require_once __DIR__ . '/Conexao.class.php';

// DAO (Data Access Object): único lugar que conversa com a tabela comentario.
class ComentarioDAO
{
    // Grava um comentário. A data usa o valor padrão do banco (data/hora atual).
    public function inserir($comentario)
    {
        try {
            $sql = "INSERT INTO comentario (chamado_fk, usuario_fk, mensagem)
                    VALUES (:chamado, :usuario, :mensagem)";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':chamado', $comentario->getChamadoId());
            $p_sql->bindValue(':usuario', $comentario->getUsuarioId());
            $p_sql->bindValue(':mensagem', $comentario->getMensagem());

            return $p_sql->execute();
        } catch (Exception $e) {
            error_log('Erro ao gravar comentário: ' . $e->getMessage());
            return false;
        }
    }

    // Lista os comentários de um chamado, do mais antigo para o mais novo,
    // já trazendo o nome e o tipo de quem escreveu.
    public function listarPorChamado($chamadoId)
    {
        try {
            $sql = "SELECT cm.id_pk, cm.mensagem, cm.data, u.nome, u.tipo
                    FROM comentario cm
                    INNER JOIN usuario u ON u.id_pk = cm.usuario_fk
                    WHERE cm.chamado_fk = :chamado
                    ORDER BY cm.data ASC, cm.id_pk ASC";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':chamado', $chamadoId);
            $p_sql->execute();

            return $p_sql->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Erro ao listar comentários: ' . $e->getMessage());
            return [];
        }
    }
}