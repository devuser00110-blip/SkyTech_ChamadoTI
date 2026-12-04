<?php

require_once __DIR__ . '/Conexao.class.php';

// DAO da tabela categoria.
class CategoriaDAO
{
    public function listar()
    {
        try {
            $sql = "SELECT id_pk, nome FROM categoria ORDER BY nome";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->execute();

            return $p_sql->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Erro ao listar categorias: ' . $e->getMessage());
            return [];
        }
    }

    // Procura uma categoria pelo nome (para não cadastrar repetida).
    // Devolve um array ou false.
    public function buscarPorNome($nome)
    {
        try {
            $sql = "SELECT id_pk, nome FROM categoria WHERE nome = :nome";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':nome', $nome);
            $p_sql->execute();

            return $p_sql->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log('Erro ao buscar categoria: ' . $e->getMessage());
            return false;
        }
    }

    public function inserir($nome)
    {
        try {
            $sql = "INSERT INTO categoria (nome) VALUES (:nome)";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':nome', $nome);

            return $p_sql->execute();
        } catch (Exception $e) {
            error_log('Erro ao cadastrar categoria: ' . $e->getMessage());
            return false;
        }
    }

    public function renomear($id, $nome)
    {
        try {
            $sql = "UPDATE categoria SET nome = :nome WHERE id_pk = :id";
            $p_sql = Conexao::getInstance()->prepare($sql);
            $p_sql->bindValue(':nome', $nome);
            $p_sql->bindValue(':id', $id);

            return $p_sql->execute();
        } catch (Exception $e) {
            error_log('Erro ao renomear categoria: ' . $e->getMessage());
            return false;
        }
    }
}