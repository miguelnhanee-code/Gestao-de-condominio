<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/solicitarManutencaoModel.php");
include_once(__DIR__ . "/../Model/arrendamentoModel.php");

class SolicitarManutencaoController
{
    private PedidoManutencao $pedido;

    public function __construct() {}

    public function listarPedidoManutencao()
    {
        $pedidos = array();
        $pedidos = PedidoManutencao::getAll();
        return encode($pedidos);
    }

    public function encontraPedidoManutencao($idPedidoManutencao)
    {
        $pedido = PedidoManutencao::getPedidoManutencaoById($idPedidoManutencao);
        if ($pedido) {
            return encode($pedido);
        }
    }

    public function criacaoPedidoManutencao($pedido)
    {
        $idResidencia = null;

        foreach (Arrendamento::getAll() as $arrendamento) {
            if ($arrendamento['idUtilizador'] == $pedido['idUtilizador'] && $arrendamento['estado'] == 'Ativo') {
                $idResidencia = $arrendamento['idResidencia'];
            }
        }
        if ($idResidencia == null) {
            return msgReturn("Não tem nenhum arrendamento activo", 0);
        }
        
        $this->pedido = new PedidoManutencao(
            null,
            $pedido['idUtilizador'],
            $idResidencia,
            $pedido['descricao'],
            date('Y-m-d'),
            'Em análise',
            null,
            $pedido['categoria']
        );

        if ($this->pedido->save()) {
            return msgReturn("Sucesso! Pedido de manutenção adicionado", 1);
        } else {
            return msgReturn("Erro! Não consegui adicionar pedido de manutenção", 0);
        }
    }

    public function edicaoPedidoManutencao($idPedidoManutencao, $pedido)
    {
        $this->pedido = PedidoManutencao::getPedidoManutencao($idPedidoManutencao);
        if ($this->pedido == null) {
            return msgReturn("Erro! Pedido de manutenção não encontrado", 0);
        }
        $this->pedido->setIdUtilizador($pedido['idUtilizador']);
        $this->pedido->setIdResidencia($pedido['idResidencia']);
        $this->pedido->setDescricao($pedido['descricao']);
        $this->pedido->setData_pedido($pedido['data_pedido']);
        $this->pedido->setEstado($pedido['estado']);
        $this->pedido->setIdTecnico($pedido['idTecnico']);

        if ($this->pedido->update()) {
            return msgReturn("Sucesso! Pedido de manutenção actualizado", 1);
        } else {
            return msgReturn("Erro! Não consegui actualizar pedido de manutenção", 0);
        }
    }

    public function remocaoPedidoManutencao($idPedidoManutencao)
    {
        $this->pedido = PedidoManutencao::getPedidoManutencao($idPedidoManutencao);
        if ($this->pedido == null) {
            return msgReturn("Erro! Pedido de manutenção não encontrado", 0);
        }
        if ($this->pedido->delete()) {
            return msgReturn("Sucesso! Pedido de manutenção removido", 1);
        } else {
            return msgReturn("Erro! Não consegui remover pedido de manutenção", 0);
        }
    }
}