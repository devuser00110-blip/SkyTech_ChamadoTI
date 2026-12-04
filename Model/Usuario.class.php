<?php

// ENTIDADE: representa um usuário. Só guarda dados (atributos, getters e setters).
// Quem grava e busca no banco é a UsuarioDAO.
class Usuario
{
    private $id;
    private $nome;
    private $email;
    private $senha;
    private $tipo = 'usuario';
    private $trocarSenha = 1;

    public function getId()
    {
        return $this->id;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getSenha()
    {
        return $this->senha;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function getTrocarSenha()
    {
        return $this->trocarSenha;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function setSenha($senha)
    {
        $this->senha = $senha;
    }

    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
    }

    public function setTrocarSenha($trocarSenha)
    {
        $this->trocarSenha = $trocarSenha;
    }
}