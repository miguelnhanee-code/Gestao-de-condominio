
<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/arrendamentoModel.php");

function verificarArrendamento($idUtilizador)
{
    $resultado = Arrendamento::verificarAtivo($idUtilizador);

    return $resultado;
}

function listarArrendamento()
{
    $arrendamentos = Arrendamento::getAll();

    return $arrendamentos;
}

function criacaoArrendamento($arrendamento)
{
    $idResidencia = $arrendamento->getIdResidencia();

    if (Arrendamento::verificarResidenciaAtiva($idResidencia)) {
        echo "Esta residência já se encontra arrendada";
        return false;
    }

    $resultado = $arrendamento->save();

    if ($resultado) {
        echo "Arrendamento inserido";
    } else {
        echo "Ocorreu um erro ao gravar os dados";
    }

    return $resultado;
}

function remocaoArrendamento($idArrendamento)
{
    $arrendamento = Arrendamento::getArrendamento($idArrendamento);

    if ($arrendamento != null) {
        $resultado = $arrendamento->deleta();

        return $resultado;
    }

    return false;
}

function edicaoArrendamento($arrendamento)
{
    $idResidencia = $arrendamento->getIdResidencia();
    $idArrendamento = $arrendamento->getIdArrendamento();

    if (Arrendamento::verificarResidenciaAtiva($idResidencia, $idArrendamento)) {
        echo "Esta residência já se encontra arrendada";
        return false;
    }

    $resultado = $arrendamento->update();

    if ($resultado) {
        echo "Arrendamento actualizado";
    } else {
        echo "Ocorreu um erro ao actualizar os dados";
    }

    return $resultado;
}

function encontraArrendamento($idArrendamento)
{
    $arrendamento = Arrendamento::getArrendamento($idArrendamento);

    return $arrendamento;
}

function encontraArrendamentoAtivo($idUtilizador)
{
    $arrendamento = Arrendamento::getArrendamentoAtivo($idUtilizador);

    return $arrendamento;
}
