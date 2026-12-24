
<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/solicitarManutencaoModel.php");

function listarPedidoManutencao()
{
    $pedidos = PedidoManutencao::getAll();
    return $pedidos;
}

function criacaoPedidoManutencao($pedido)
{
    $resultado = $pedido->save();

    if ($resultado) {
        echo "Pedido de manutenção inserido";
    } else {
        echo "Ocorreu um erro ao gravar os dados";
    }

    return $resultado;
}

function remocaoPedidoManutencao($idPedidoManutencao)
{
    $pedido = PedidoManutencao::getPedidoManutencao($idPedidoManutencao);

    if ($pedido != null) {
        $resultado = $pedido->deleta();
        return $resultado;
    }

    return false;
}

function edicaoPedidoManutencao($pedido)
{
    $resultado = $pedido->update();

    if ($resultado) {
        echo "Pedido de manutenção actualizado";
    } else {
        echo "Ocorreu um erro ao actualizar os dados";
    }

    return $resultado;
}

function encontraPedidoManutencao($idPedidoManutencao)
{
    $pedido = PedidoManutencao::getPedidoManutencao($idPedidoManutencao);
    return $pedido;
}
