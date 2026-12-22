<?php

class PedidoManutencao
{
    private $idPedidoManutencao;
    private $idUtilizador;
    private $idResidencia;
    private $descricao;
    private $data_pedido;
    private $estado;
    private $idTecnico;

    public function __construct($idPedidoManutencao, $idUtilizador, $idResidencia, $descricao, $data_pedido, $estado, $idTecnico)
    {
        $this->idPedidoManutencao = $idPedidoManutencao;
        $this->idUtilizador = $idUtilizador;
        $this->idResidencia = $idResidencia;
        $this->descricao = $descricao;
        $this->data_pedido = $data_pedido;
        $this->estado = $estado;
        $this->idTecnico = $idTecnico;
    }

    public function getIdPedidoManutencao()
    {
        return $this->idPedidoManutencao;
    }

    public function setIdPedidoManutencao($idPedidoManutencao)
    {
        $this->idPedidoManutencao = $idPedidoManutencao;
        return $this;
    }

    public function getIdUtilizador()
    {
        return $this->idUtilizador;
    }

    public function setIdUtilizador($idUtilizador)
    {
        $this->idUtilizador = $idUtilizador;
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

    public function getDescricao()
    {
        return $this->descricao;
    }

    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
        return $this;
    }

    public function getData_pedido()
    {
        return $this->data_pedido;
    }

    public function setData_pedido($data_pedido)
    {
        $this->data_pedido = $data_pedido;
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

    public function getIdTecnico()
    {
        return $this->idTecnico;
    }

    public function setIdTecnico($idTecnico)
    {
        $this->idTecnico = $idTecnico;
        return $this;
    }
}
