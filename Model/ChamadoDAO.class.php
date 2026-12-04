<?php

require_once __DIR__ . '/Conexao.class.php';

// DAO (Data Access Object): único lugar que conversa com a tabela chamado.
class ChamadoDAO
{
    // Grava um chamado novo. O status e a data de abertura usam os valores
    // padrão do banco ('aberto' e a data/hora atual). O técnico fica vazio (NULL)
    // até alguém assumir o chamado.
    public function inserir($chamado)
    {
        try {
            $sql = "INSERT INTO chamado (usuario_fk, setor_fk, categoria_fk, titulo, descricao, prioridade)
                    VALUES (:usuario, :setor,
                            :categoria, :titulo, :descricao, :prioridade)";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':usuario', $chamado->getUsuarioId());
            $p_sql->bindValue(':setor', $chamado->getSetorId());
            $p_sql->bindValue(':categoria', $chamado->getCategoriaId());
            $p_sql->bindValue(':titulo', $chamado->getTitulo());
            $p_sql->bindValue(':descricao', $chamado->getDescricao());
            $p_sql->bindValue(':prioridade', $chamado->getPrioridade());

            return $p_sql->execute();
        } catch (Exception $e) {
            error_log('Erro ao abrir chamado: ' . $e->getMessage());
            return false;
        }
    }

    // Lista os chamados de um usuário, do mais novo para o mais antigo,
    // já trazendo o nome da categoria.
    public function listarPorUsuario($usuarioId)
    {
        try {
            $sql = "SELECT c.id_pk, c.titulo, c.prioridade, c.status, c.data_abertura,
                           cat.nome AS categoria
                    FROM chamado c
                    INNER JOIN categoria cat ON cat.id_pk = c.categoria_fk
                    WHERE c.usuario_fk = :usuario
                    ORDER BY c.data_abertura DESC, c.id_pk DESC";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':usuario', $usuarioId);
            $p_sql->execute();

            return $p_sql->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Erro ao listar chamados: ' . $e->getMessage());
            return [];
        }
    }

    // Lista todos os chamados (visão do técnico): os abertos primeiro, depois
    // em andamento, resolvidos e fechados. Traz o nome de quem abriu, da
    // categoria e do técnico responsável (que pode estar vazio).
    public function listarTodos()
    {
        try {
            $sql = "SELECT c.id_pk, c.titulo, c.descricao, c.prioridade, c.status,
                           c.data_abertura, c.tecnico_fk,
                           cat.nome AS categoria,
                           u.nome   AS solicitante,
                           s.nome   AS setor,
                           t.nome   AS tecnico
                    FROM chamado c
                    INNER JOIN categoria cat ON cat.id_pk = c.categoria_fk
                    INNER JOIN usuario u     ON u.id_pk   = c.usuario_fk
                    LEFT JOIN setor s        ON s.id_pk   = c.setor_fk
                    LEFT JOIN usuario t      ON t.id_pk   = c.tecnico_fk
                    ORDER BY FIELD(c.status, 'aberto', 'em_andamento', 'resolvido', 'fechado'),
                             c.data_abertura DESC, c.id_pk DESC";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->execute();

            return $p_sql->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Erro ao listar todos os chamados: ' . $e->getMessage());
            return [];
        }
    }

    // Busca um chamado pelo número, com os nomes de quem abriu, da categoria
    // e do técnico. Devolve um array ou false se não existir.
    public function buscarPorId($chamadoId)
    {
        try {
            $sql = "SELECT c.id_pk, c.usuario_fk, c.tecnico_fk, c.titulo, c.descricao,
                           c.prioridade, c.status, c.data_abertura, c.data_fechamento,
                           cat.nome AS categoria,
                           u.nome   AS solicitante,
                           s.nome   AS setor,
                           t.nome   AS tecnico
                    FROM chamado c
                    INNER JOIN categoria cat ON cat.id_pk = c.categoria_fk
                    INNER JOIN usuario u     ON u.id_pk   = c.usuario_fk
                    LEFT JOIN setor s        ON s.id_pk   = c.setor_fk
                    LEFT JOIN usuario t      ON t.id_pk   = c.tecnico_fk
                    WHERE c.id_pk = :id";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':id', $chamadoId);
            $p_sql->execute();

            return $p_sql->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Erro ao buscar chamado: ' . $e->getMessage());
            return false;
        }
    }

    // O técnico assume o chamado: grava o técnico e muda o status para
    // 'em_andamento'. A condição "tecnico_fk IS NULL" garante que, se dois
    // técnicos clicarem ao mesmo tempo, só o primeiro consegue.
    // Devolve true se assumiu e false se não foi possível.
    public function assumir($chamadoId, $tecnicoId)
    {
        try {
            $sql = "UPDATE chamado
                    SET tecnico_fk = :tecnico, status = 'em_andamento'
                    WHERE id_pk = :id AND tecnico_fk IS NULL";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':tecnico', $tecnicoId);
            $p_sql->bindValue(':id', $chamadoId);
            $p_sql->execute();

            return $p_sql->rowCount() > 0;
        } catch (Exception $e) {
            error_log('Erro ao assumir chamado: ' . $e->getMessage());
            return false;
        }
    }

    // Muda o status de um chamado, mas só se ele estiver atribuído a este técnico.
    // Ao resolver ou fechar, grava a data de fechamento; se voltar para
    // 'em_andamento', limpa a data.
    public function atualizarStatus($chamadoId, $status, $tecnicoId)
    {
        try {
            // Valor escolhido aqui no código (nunca vem do usuário), por isso é seguro
            $fechamento = in_array($status, ['resolvido', 'fechado'], true) ? 'NOW()' : 'NULL';

            $sql = "UPDATE chamado
                    SET status = :status, data_fechamento = $fechamento
                    WHERE id_pk = :id AND tecnico_fk = :tecnico";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':status', $status);
            $p_sql->bindValue(':id', $chamadoId);
            $p_sql->bindValue(':tecnico', $tecnicoId);
            $p_sql->execute();

            return $p_sql->rowCount() > 0;
        } catch (Exception $e) {
            error_log('Erro ao atualizar status: ' . $e->getMessage());
            return false;
        }
    }
}