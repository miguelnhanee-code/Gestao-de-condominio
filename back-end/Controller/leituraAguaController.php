
<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/leituraAguaModel.php");

function calcularCustoAgua($idResidencia, $leituraAtual, $dataLeitura)
{
    $leituraAnterior = (float) LeituraAgua::getLeituraAnterior($idResidencia, $dataLeitura);

    $consumo = (float) $leituraAtual - $leituraAnterior;

    if ($consumo > 0) {
        return $consumo * 50;
    }

    return 0;
}

function listarLeituraAgua()
{
    $leituras = LeituraAgua::getAll();
    return $leituras;
}

function criacaoLeituraAgua($leitura)
{
    $resultado = $leitura->save();

    if ($resultado) {
        echo "Leitura de água inserida";
    } else {
        echo "Ocorreu um erro ao gravar os dados";
    }

    return $resultado;
}

function remocaoLeituraAgua($idLeituraAgua)
{
    $leitura = LeituraAgua::getLeituraAgua($idLeituraAgua);

    if ($leitura != null) {
        $resultado = $leitura->deleta();
        return $resultado;
    }

    return false;
}

function edicaoLeituraAgua($leitura)
{
    $resultado = $leitura->update();

    if ($resultado) {
        echo "Leitura de água actualizada";
    } else {
        echo "Ocorreu um erro ao actualizar os dados";
    }

    return $resultado;
}

function encontraLeituraAgua($idLeituraAgua)
{
    $leitura = LeituraAgua::getLeituraAgua($idLeituraAgua);
    return $leitura;
}
