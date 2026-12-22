<?php

class Pagamento
{
    private $idPagamento;
    private $idFactura;
    private $metodo;
    private $valor;
    private $data_pagamento;
    private $estado;
    private $telefone;
    private $referencia;
    private $transacao;

    public function __construct($idPagamento, $idFactura, $metodo, $valor, $data_pagamento, $estado, $telefone, $referencia, $transacao)
    {
        $this->idPagamento = $idPagamento;
        $this->idFactura = $idFactura;
        $this->metodo = $metodo;
        $this->valor = $valor;
        $this->data_pagamento = $data_pagamento;
        $this->estado = $estado;
        $this->telefone = $telefone;
        $this->referencia = $referencia;
        $this->transacao = $transacao;
    }

    public function getIdPagamento()
    {
        return $this->idPagamento;
    }

    public function setIdPagamento($idPagamento)
    {
        $this->idPagamento = $idPagamento;
        return $this;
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

    public function getMetodo()
    {
        return $this->metodo;
    }

    public function setMetodo($metodo)
    {
        $this->metodo = $metodo;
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

    public function getData_pagamento()
    {   
        return $this->data_pagamento;
    }

    public function setData_pagamento($data_pagamento)
    {
        $this->data_pagamento = $data_pagamento;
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

    public function getTelefone()
    {
        return $this->telefone;
    }

    public function setTelefone($telefone)
    {
        $this->telefone = $telefone;
        return $this;
    }

    public function getReferencia()
    {
        return $this->referencia;
    }

    public function setReferencia($referencia)
    {
        $this->referencia = $referencia;
        return $this;
    }

    public function getTransacao()
    {
        return $this->transacao;
    }

    public function setTransacao($transacao)
    {
        $this->transacao = $transacao;
        return $this;
    }
}