<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/pagamentoModel.php");

function listarPagamento()
{
    $pagamentos = Pagamento::getAll();
    return $pagamentos;
}

function criacaoPagamento($pagamento)
{
    $resultado = $pagamento->save();
    if ($resultado) {
        echo "Pagamento inserido";
    } else {
        echo "Ocorreu um erro ao gravar os dados";
    }
    return $resultado;
}

function remocaoPagamento($idPagamento)
{
    $pagamento = Pagamento::getPagamento($idPagamento);
    if ($pagamento != null) {
        $resultado = $pagamento->deleta();
        return $resultado;
    }
    return false;
}

function edicaoPagamento($pagamento)
{
    $resultado = $pagamento->update();
    if ($resultado) {
        echo "Pagamento actualizado";
    } else {
        echo "Ocorreu um erro ao actualizar os dados";
    }
    return $resultado;
}

function encontraPagamento($idPagamento)
{
    $pagamento = Pagamento::getPagamento($idPagamento);
    return $pagamento;
}
