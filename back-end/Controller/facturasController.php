<?php
include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/facturaModel.php");

function listarFactura()
{
    $facturas = Factura::getAll();
    return $facturas;
}

function criacaoFactura($factura)
{
    $resultado = $factura->save();
    if ($resultado) {
        echo "Factura inserida";
    } else {
        echo "Ocorreu um erro ao gravar os dados";
    }
    return $resultado;
}

function remocaoFactura($idFactura)
{
    $factura = Factura::getFactura($idFactura);
    if ($factura != null) {
        $resultado = $factura->deleta();
        return $resultado;
    }
    return false;
}

function edicaoFactura($factura)
{
    $resultado = $factura->update();
    if ($resultado) {
        echo "Factura actualizada";
    } else {
        echo "Ocorreu um erro ao actualizar os dados";
    }
    return $resultado;
}

function encontraFactura($idFactura)
{
    $factura = Factura::getFactura($idFactura);
    return $factura;
}
