<?php

include_once(__DIR__ . "/../Model/leituraAguaModel.php");

$conexao = mysqli_connect("localhost", "root", "", "gestaocondominio");

function calcularCustoAgua($idResidencia, $leituraAtual, $dataLeitura)
{
    global $conexao;
    $sql = "select leitura from leitura_agua
        where idResidencia=" . $idResidencia . "
        and data_leitura < '" . $dataLeitura . "'
        order by data_leitura desc, idLeituraAgua desc limit 1";
    $result = mysqli_query($conexao, $sql);
    $leituraAnterior = 0;
    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        $leituraAnterior = (float) $rs['leitura'];
    }

    $consumo = (float) $leituraAtual - $leituraAnterior;
    if ($consumo > 0) {
        return $consumo * 50;
    }

    return 0;
}


function listarLeituraAgua()
{
    global $conexao;
    $leituras = array();
    $sql = "select * from leitura_agua";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $leitura = new LeituraAgua(
                $rs['idLeituraAgua'],
                $rs['idResidencia'],
                $rs['data_leitura'],
                $rs['leitura'],
                $rs['custo']
            );
            array_push($leituras, $leitura);
        }
    }

    return $leituras;
}

function criacaoLeituraAgua($leitura)
{
    global $conexao;
    $sql = "insert into leitura_agua (idResidencia, data_leitura, leitura, custo)
        values ('{$leitura->getIdResidencia()}',
        '{$leitura->getData_leitura()}',
        '{$leitura->getLeitura()}',
        '{$leitura->getCusto()}')";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        echo "Leitura de água inserida";
    } else {
        echo "Ocorreu um erro ao gravar os dados: " . mysqli_error($conexao);
    }
}

function remocaoLeituraAgua($idLeituraAgua)
{
    global $conexao;
    $sql = "delete from leitura_agua where idLeituraAgua=" . $idLeituraAgua;
    mysqli_query($conexao, $sql);
}

function edicaoLeituraAgua($leitura)
{
    global $conexao;
    $sql = "update leitura_agua set
        idResidencia='{$leitura->getIdResidencia()}',
        data_leitura='{$leitura->getData_leitura()}',
        leitura='{$leitura->getLeitura()}',
        custo='{$leitura->getCusto()}'
        where idLeituraAgua={$leitura->getIdLeituraAgua()}";
    $result = mysqli_query($conexao, $sql);

    if (!$result) {
        echo "Ocorreu um erro ao atualizar os dados: " . mysqli_error($conexao);
    }
}

function encontraLeituraAgua($id)
{
    global $conexao;
    $sql = "select * from leitura_agua where idLeituraAgua=" . $id;
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        return new LeituraAgua(
            $rs['idLeituraAgua'],
            $rs['idResidencia'],
            $rs['data_leitura'],
            $rs['leitura'],
            $rs['custo']
        );
    }

    return null;
}
