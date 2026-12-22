<?php
include_once(__DIR__ . "/../Model/FacturaModel.php");
$conexao = mysqli_connect("localhost", "root", "", "gestaocondominio");

function listarFactura()
{
    global $conexao;
    $facturas = array();
    $sql = "SELECT * FROM factura";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {

            $factura = new Factura(
                $rs['idFactura'],
                $rs['idArrendamento'],
                $rs['idLeituraAgua'],
                $rs['mes_referencia'],
                $rs['data_vencimento'],
                $rs['tipo'],
                $rs['data_emissao'],
                $rs['valor'],
                $rs['estado']
            );
            array_push($facturas, $factura);
        }
    }
    return $facturas;
}

function criacaoFactura($factura)
{
    global $conexao;
    $sql = "INSERT INTO factura
    (idArrendamento, idLeituraAgua, mes_referencia, data_vencimento, tipo, data_emissao, valor, estado)
    VALUES (
    '{$factura->getIdArrendamento()}',
    '{$factura->getIdLeituraAgua()}',
    '{$factura->getMesReferencia()}',
    '{$factura->getDataVencimento()}',
    '{$factura->getTipo()}',
    '{$factura->getDataEmissao()}',
    '{$factura->getValor()}',
    '{$factura->getEstado()}'
    )";

    $result = mysqli_query($conexao, $sql);

    if ($result) {
        echo "Factura inserida";
    } else {
        echo "Ocorreu um erro ao gravar os dados: " . mysqli_error($conexao);
    }
}

function remocaoFactura($idFactura)
{
    global $conexao;
    $sql = "DELETE FROM factura WHERE idFactura=" . $idFactura;
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        // registarAccao("Removeu factura");
    }
}

function edicaoFactura($factura)
{
    global $conexao;
    $sql = "UPDATE factura SET
    idArrendamento='{$factura->getIdArrendamento()}',
    idLeituraAgua='{$factura->getIdLeituraAgua()}',
    mes_referencia='{$factura->getMesReferencia()}',
    data_vencimento='{$factura->getDataVencimento()}',
    tipo='{$factura->getTipo()}',
    data_emissao='{$factura->getDataEmissao()}',
    valor='{$factura->getValor()}',
    estado='{$factura->getEstado()}'
    WHERE idFactura={$factura->getIdFactura()}";

    $result = mysqli_query($conexao, $sql);

    if ($result) {
        // registarAccao("Editou factura");
    } else {
        echo "Ocorreu um erro ao atualizar os dados: " . mysqli_error($conexao);
    }
}

function encontraFactura($idFactura)
{
    global $conexao;
    $sql = "SELECT * FROM factura WHERE idFactura=" . $idFactura;
    $result = mysqli_query($conexao, $sql);
    if ($result && mysqli_num_rows($result) > 0) {

        $rs = mysqli_fetch_assoc($result);

        return new Factura(
            $rs['idFactura'],
            $rs['idArrendamento'],
            $rs['idLeituraAgua'],
            $rs['mes_referencia'],
            $rs['data_vencimento'],
            $rs['tipo'],
            $rs['data_emissao'],
            $rs['valor'],
            $rs['estado']
        );
    }

    return null;
}
