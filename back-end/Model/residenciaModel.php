<?php

class Residencia
{
    private $idResidencia;
    private $tipologia;
    private $descricao;
    private $valorMensal;
    private $contadorAgua;
    private $foto;
    private $estado;

    public function __construct($idResidencia, $tipologia, $descricao, $valorMensal, $contadorAgua, $foto, $estado)
    {
        $this->idResidencia = $idResidencia;
        $this->tipologia = $tipologia;
        $this->descricao = $descricao;
        $this->valorMensal = $valorMensal;
        $this->contadorAgua = $contadorAgua;
        $this->foto = $foto;
        $this->estado = $estado;
    }

    public function getIdResidencia()
    {
        return $this->idResidencia;
    }

    public function setIdResidencia($idResidencia)
    {
        $this->idResidencia = $idResidencia;
        return $this;
    }

    public function getTipologia()
    {
        return $this->tipologia;
    }

    public function setTipologia($tipologia)
    {
        $this->tipologia = $tipologia;
        return $this;
    }

    public function getDescricao()
    {
        return $this->descricao;
    }

    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
        return $this;
    }

    public function getValorMensal()
    {
        return $this->valorMensal;
    }

    public function setValorMensal($valorMensal)
    {
        $this->valorMensal = $valorMensal;
        return $this;
    }

    public function getContadorAgua()
    {
        return $this->contadorAgua;
    }

    public function setContadorAgua($contadorAgua)
    {
        $this->contadorAgua = $contadorAgua;
        return $this;
    }

    public function getFoto()
    {
        return $this->foto;
    }

    public function setFoto($foto)
    {
        $this->foto = $foto;
        return $this;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
        return $this;
    }
}