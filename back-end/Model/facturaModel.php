<?php

class Factura
{
    private $idFactura;
    private $idArrendamento;
    private $idLeituraAgua;
    private $mes_referencia;
    private $data_vencimento;
    private $tipo;
    private $data_emissao;
    private $valor;
    private $estado;

    public function __construct($idFactura, $idArrendamento, $idLeituraAgua, $mes_referencia, $data_vencimento, $tipo, $data_emissao, $valor, $estado)
    {
        $this->idFactura = $idFactura;
        $this->idArrendamento = $idArrendamento;
        $this->idLeituraAgua = $idLeituraAgua;
        $this->mes_referencia = $mes_referencia;
        $this->data_vencimento = $data_vencimento;
        $this->tipo = $tipo;
        $this->data_emissao = $data_emissao;
        $this->valor = $valor;
        $this->estado = $estado;
    }

    public function getIdFactura()
    {
        return $this->idFactura;
    }

    public function setIdFactura($idFactura)
    {
        $this->idFactura = $idFactura;
        return $this;
    }

    public function getIdArrendamento()
    {
        return $this->idArrendamento;
    }

    public function setIdArrendamento($idArrendamento)
    {
        $this->idArrendamento = $idArrendamento;
        return $this;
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

    public function getMes_referencia()
    {
        return $this->mes_referencia;
    }

    public function setMes_referencia($mes_referencia)
    {
        $this->mes_referencia = $mes_referencia;
        return $this;
    }

    public function getData_vencimento()
    {
        return $this->data_vencimento;
    }

    public function setData_vencimento($data_vencimento)
    {
        $this->data_vencimento = $data_vencimento;
        return $this;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
        return $this;
    }

    public function getData_emissao()
    {
        return $this->data_emissao;
    }

    public function setData_emissao($data_emissao)
    {
        $this->data_emissao = $data_emissao;
        return $this;
    }

    public function getValor()
    {
        return $this->valor;
    }

    public function setValor($valor)
    {
        $this->valor = $valor;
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