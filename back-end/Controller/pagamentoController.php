<?php

require_once __DIR__ . '/../../mpesa-php-sdk/vendor/autoload.php';
include_once(__DIR__ . "/../Model/pagamentoModel.php");

use Paymentsds\MPesa\Client;
use Paymentsds\MPesa\Environment;

$conexao = mysqli_connect("localhost", "root", "", "gestaocondominio");

// function receberPagamento($telefone, $referencia, $transacao, $valor)
// {
//     $client = new Client([
//         'apiKey' => '',
//         'publicKey' => '',
//         'serviceProviderCode' => '',
//         'environment' => Environment::SANDBOX
//     ]);

//     $paymentData = [
//         'from' => $telefone,
//         'reference' => $referencia,
//         'transaction' => $transacao,
//         'amount' => $valor
//     ];

//     $result = $client->receive($paymentData);

//     if ($result->success) {
//         return true;
//     } else {
//         return false;
//     }
// }
function listarPagamento()
{
    global $conexao;
    $pagamentos = array();
    $sql = "select * from pagamento";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $pagamento = new Pagamento(
                $rs['idPagamento'],
                $rs['idFactura'],
                $rs['metodo'],
                $rs['valor'],
                $rs['data_pagamento'],
                $rs['estado'],
                $rs['telefone'],
                $rs['referencia'],
                $rs['transacao']
            );
            array_push($pagamentos, $pagamento);
        }
    }

    return $pagamentos;
}
function criacaoPagamento($pagamento)
{
    global $conexao;
    $sql = "INSERT INTO pagamento
        (idFactura, metodo, valor, data_pagamento, estado, telefone, referencia, transacao)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $consulta = mysqli_prepare($conexao, $sql);
    if (!$consulta) {
        error_log("Erro ao preparar o registo do pagamento: " . mysqli_error($conexao));
        return false;
    }

    $idFactura = $pagamento->getIdFactura();
    $metodo = $pagamento->getMetodo();
    $valor = (float) $pagamento->getValor();
    $dataPagamento = $pagamento->getData_pagamento();
    $estado = $pagamento->getEstado();
    $telefone = $pagamento->getTelefone();
    $referencia = $pagamento->getReferencia();
    $transacao = $pagamento->getTransacao();

    mysqli_stmt_bind_param(
        $consulta,
        "issdssss",
        $idFactura,
        $metodo,
        $valor,
        $dataPagamento,
        $estado,
        $telefone,
        $referencia,
        $transacao
    );

    if (!mysqli_stmt_execute($consulta)) {
        error_log("Erro ao registar o pagamento: " . mysqli_stmt_error($consulta));
        mysqli_stmt_close($consulta);
        return false;
    }

    mysqli_stmt_close($consulta);
    return true;
}

function remocaoPagamento($idPagamento)
{
    global $conexao;
    $sql = "delete from pagamento where idPagamento=" . $idPagamento;
    mysqli_query($conexao, $sql);
}

function edicaoPagamento($pagamento)
{
    global $conexao;
    $sql = "update pagamento set
        idFactura='{$pagamento->getIdFactura()}',
        metodo='{$pagamento->getMetodo()}',
        valor='{$pagamento->getValor()}',
        data_pagamento='{$pagamento->getData_pagamento()}',
        estado='{$pagamento->getEstado()}',
        telefone='{$pagamento->getTelefone()}',
        referencia='{$pagamento->getReferencia()}',
        transacao='{$pagamento->getTransacao()}'
        where idPagamento={$pagamento->getIdPagamento()}";
    $result = mysqli_query($conexao, $sql);

    if (!$result) {
        echo "Ocorreu um erro ao atualizar os dados: " . mysqli_error($conexao);
    }
}

function encontraPagamento($id)
{
    global $conexao;
    $sql = "select * from pagamento where idPagamento=" . $id;
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        return new Pagamento(
            $rs['idPagamento'],
            $rs['idFactura'],
            $rs['metodo'],
            $rs['valor'],
            $rs['data_pagamento'],
            $rs['estado'],
            $rs['telefone'],
            $rs['referencia'],
            $rs['transacao']
        );
    }

    return null;
}
