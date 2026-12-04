<?php

require_once __DIR__ . '/Conexao.class.php';

// DAO da tabelo setor.
class SetorDAO
{
    public function listar()
    {
        try {
            $sql = "SELECT id_pk, nome FROM setor ORDER BY nome";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->execute();

            return $p_sql->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Erro ao listar setores: ' . $e->getMessage());
            return [];
        }
    }

    // Procura um setor pelo nome (para não cadastrar repetido).
    // Devolve um array ou false.
    public function buscarPorNome($nome)
    {
        try {
            $sql = "SELECT id_pk, nome FROM setor WHERE nome = :nome";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':nome', $nome);
            $p_sql->execute();

            return $p_sql->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Erro ao buscar setor: ' . $e->getMessage());
            return false;
        }
    }

    public function inserir($nome)
    {
        try {
            $sql = "INSERT INTO setor (nome) VALUES (:nome)";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':nome', $nome);

            return $p_sql->execute();
        } catch (Exception $e) {
            error_log('Erro ao cadastrar setor: ' . $e->getMessage());
            return false;
        }
    }

    public function renomear($id, $nome)
    {
        try {
            $sql = "UPDATE setor SET nome = :nome WHERE id_pk = :id";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':nome', $nome);
            $p_sql->bindValue(':id', $id);

            return $p_sql->execute();
        } catch (Exception $e) {
            error_log('Erro ao renomear setor: ' . $e->getMessage());
            return false;
        }
    }
}