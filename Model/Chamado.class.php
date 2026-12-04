<?php

// ENTIDADE: representa um chamado. Só guarda dados (atributos, getters e setters).
// Quem grava e busca no banco é a ChamadoDAO.
class Chamado
{
    private $id;
    private $usuarioId;
    private $tecnicoId;
    private $categoriaId;
    private $setorId;
    private $titulo;
    private $descricao;
    private $prioridade = 'media';
    private $status = 'aberto';

    public function getId()
    {
        return $this->id;
    }

    public function getUsuarioId()
    {
        return $this->usuarioId;
    }

    public function getTecnicoId()
    {
        return $this->tecnicoId;
    }

    public function getCategoriaId()
    {
        return $this->categoriaId;
    }

    public function getSetorId()
    {
        return $this->setorId;
    }

    public function getTitulo()
    {
        return $this->titulo;
    }

    public function getDescricao()
    {
        return $this->descricao;
    }

    public function getPrioridade()
    {
        return $this->prioridade;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function setUsuarioId($usuarioId)
    {
        $this->usuarioId = $usuarioId;
    }

    public function setTecnicoId($tecnicoId)
    {
        $this->tecnicoId = $tecnicoId;
    }

    public function setCategoriaId($categoriaId)
    {
        $this->categoriaId = $categoriaId;
    }

    public function setSetorId($setorId)
    {
        $this->setorId = $setorId;
    }

    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;
    }

    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
    }

    public function setPrioridade($prioridade)
    {
        $this->prioridade = $prioridade;
    }

    public function setStatus($status)
    {
        $this->status = $status;
    }
}