<?php

class LeituraAgua
{
    private $idLeituraAgua;
    private $idResidencia;
    private $data_leitura;
    private $leitura;
    private $custo;

    public function __construct($idLeituraAgua, $idResidencia, $data_leitura, $leitura, $custo)
    {
        $this->idLeituraAgua = $idLeituraAgua;
        $this->idResidencia = $idResidencia;
        $this->data_leitura = $data_leitura;
        $this->leitura = $leitura;
        $this->custo = $custo;
    }

    public function getIdLeituraAgua()
    {
        return $this->idLeituraAgua;
    }

    public function setIdLeituraAgua($idLeituraAgua)
    {
        $this->idLeituraAgua = $idLeituraAgua;
        return $this;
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

    public function getData_leitura()
    {
        return $this->data_leitura;
    }

    public function setData_leitura($data_leitura)
    {
        $this->data_leitura = $data_leitura;
        return $this;
    }

    public function getLeitura()
    {
        return $this->leitura;
    }

    public function setLeitura($leitura)
    {
        $this->leitura = $leitura;
        return $this;
    }

    public function getCusto()
    {
        return $this->custo;
    }

    public function setCusto($custo)
    {
        $this->custo = $custo;
        return $this;
    }
}