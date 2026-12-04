<?php

// ENTIDADE: representa um comentário em um chamado. Só guarda dados.
// Quem grava e busca no banco é a ComentarioDAO.
class Comentario
{
    private $id;
    private $chamadoId;
    private $usuarioId;
    private $mensagem;

    public function getId()
    {
        return $this->id;
    }

    public function getChamadoId()
    {
        return $this->chamadoId;
    }

    public function getUsuarioId()
    {
        return $this->usuarioId;
    }

    public function getMensagem()
    {
        return $this->mensagem;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setChamadoId($chamadoId)
    {
        $this->chamadoId = $chamadoId;
    }

    public function setUsuarioId($usuarioId)
    {
        $this->usuarioId = $usuarioId;
    }

    public function setMensagem($mensagem)
    {
        $this->mensagem = $mensagem;
    }
}