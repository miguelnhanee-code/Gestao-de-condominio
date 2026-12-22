<?php

class PagamentoEnergia
{
    private $idPagamentoEnergia;
    private $idResidencia;
    private $dataPagamento;
    private $valor;
    private $consumo;

    public function __construct($idPagamentoEnergia, $idResidencia, $dataPagamento, $valor, $consumo)
    {
        $this->idPagamentoEnergia = $idPagamentoEnergia;
        $this->idResidencia = $idResidencia;
        $this->dataPagamento = $dataPagamento;
        $this->valor = $valor;
        $this->consumo = $consumo;
    }

    public function getIdPagamentoEnergia()
    {
        return $this->idPagamentoEnergia;
    }

    public function setIdPagamentoEnergia($idPagamentoEnergia)
    {
        $this->idPagamentoEnergia = $idPagamentoEnergia;
    }

    public function getIdResidencia()
    {
        return $this->idResidencia;
    }

    public function setIdResidencia($idResidencia)
    {
        $this->idResidencia = $idResidencia;
    }

    public function getDataPagamento()
    {
        return $this->dataPagamento;
    }

    public function setDataPagamento($dataPagamento)
    {
        $this->dataPagamento = $dataPagamento;
    }

    public function getValor()
    {
        return $this->valor;
    }

    public function setValor($valor)
    {
        $this->valor = $valor;
    }

    public function getConsumo()
    {
        return $this->consumo;
    }

    public function setConsumo($consumo)
    {
        $this->consumo = $consumo;
    }
}