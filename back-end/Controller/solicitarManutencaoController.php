<?php

include_once(__DIR__ . "/../Model/solicitarManutencaoModel.php");

$conexao = mysqli_connect("localhost", "root", "", "gestaocondominio");

// Devolve NULL (sem aspas) quando o valor está vazio, senão 'valor'
if (!function_exists('valorOuNull')) {
    function valorOuNull($valor)
    {
        if ($valor === null || $valor === '' || $valor === 0 || $valor === '0') {
            return "NULL";
        }
        return "'" . $valor . "'";
    }
}

function listarPedidoManutencao()
{
    global $conexao;
    $pedidos = array();
    $sql = "select * from pedido_manutencao";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $pedido = new PedidoManutencao(
                $rs['idPedidoManutencao'],
                $rs['idUtilizador'],
                $rs['idResidencia'],
                $rs['descricao'],
                $rs['data_pedido'],
                $rs['estado'],
                $rs['idTecnico']
            );
            array_push($pedidos, $pedido);
        }
    }

    return $pedidos;
}

function criacaoPedidoManutencao($pedido)
{
    global $conexao;
    $idTecnico = valorOuNull($pedido->getIdTecnico());

    $sql = "insert into pedido_manutencao
        (idUtilizador, idResidencia, descricao, data_pedido, estado, idTecnico)
        values ('{$pedido->getIdUtilizador()}',
        '{$pedido->getIdResidencia()}',
        '{$pedido->getDescricao()}',
        '{$pedido->getData_pedido()}',
        '{$pedido->getEstado()}',
        $idTecnico)";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        echo "Pedido de manutenção inserido";
    } else {
        echo "Ocorreu um erro ao gravar os dados: " . mysqli_error($conexao);
    }
}

function remocaoPedidoManutencao($idPedidoManutencao)
{
    global $conexao;
    $sql = "delete from pedido_manutencao where idPedidoManutencao=" . $idPedidoManutencao;
    mysqli_query($conexao, $sql);
}

function edicaoPedidoManutencao($pedido)
{
    global $conexao;
    $idTecnico = valorOuNull($pedido->getIdTecnico());

    $sql = "update pedido_manutencao set
        idUtilizador='{$pedido->getIdUtilizador()}',
        idResidencia='{$pedido->getIdResidencia()}',
        descricao='{$pedido->getDescricao()}',
        data_pedido='{$pedido->getData_pedido()}',
        estado='{$pedido->getEstado()}',
        idTecnico=$idTecnico
        where idPedidoManutencao={$pedido->getIdPedidoManutencao()}";
    $result = mysqli_query($conexao, $sql);

    if (!$result) {
        echo "Ocorreu um erro ao atualizar os dados: " . mysqli_error($conexao);
    }
}

function encontraPedidoManutencao($id)
{
    global $conexao;
    $sql = "select * from pedido_manutencao where idPedidoManutencao=" . $id;
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        return new PedidoManutencao(
            $rs['idPedidoManutencao'],
            $rs['idUtilizador'],
            $rs['idResidencia'],
            $rs['descricao'],
            $rs['data_pedido'],
            $rs['estado'],
            $rs['idTecnico']
        );
    }

    return null;
}