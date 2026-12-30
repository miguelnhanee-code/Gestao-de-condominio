<?php

ob_start();

require_once(__DIR__ . "/../../vendor/autoload.php");
require_once(__DIR__ . "/bd.php");
require_once(__DIR__ . "/../Model/facturaModel.php");
require_once(__DIR__ . "/../Model/arrendamentoModel.php");
require_once(__DIR__ . "/../Model/utilizador.php");
require_once(__DIR__ . "/../Model/pagamentoModel.php");

use Dompdf\Dompdf;

$id = (int) ($_GET['id'] ?? 0);
$pagamento = Pagamento::getPagamentoById($id);

if (!$pagamento) {
    exit("Pagamento não encontrado");
}

$factura = Factura::getFacturaById($pagamento['idFactura']);

if (!$factura) {
    exit("Este pagamento não tem factura associada");
}

$arrendamento = Arrendamento::getArrendamentoById($factura['idArrendamento']);
$utilizador = Utilizador::getUtilizadorById($arrendamento['idUtilizador']);

$emissao = date('d/m/Y', strtotime($factura['data_emissao']));
$data = date('d/m/Y', strtotime($pagamento['data_pagamento']));
$nome = htmlspecialchars(mb_strtoupper($utilizador['nome']));
$bi = htmlspecialchars($utilizador['nr_bi']);
$metodo = htmlspecialchars(mb_strtoupper($pagamento['metodo']));
$tipo = htmlspecialchars(mb_strtoupper($factura['tipo']));
$mes = htmlspecialchars($factura['mes_referencia']);
$valor = $pagamento['valor'] . " MT";

$logo = "data:image/png;base64," . base64_encode(file_get_contents(__DIR__ . "/../../front-end/assets/img/logo.png"));

$html = "
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #000; margin: 10px 20px; }
    table { width: 100%; border-collapse: collapse; }
    td { padding: 5px 0; }
    h1 { font-size: 22px; margin: 0; }
    h2 { font-size: 16px; margin: 35px 0 12px; }
    .dados td { padding-left: 18px; }
    .dados td.dado { text-align: right; padding-right: 40px; }
    .total { text-align: center; font-size: 16px; font-weight: bold; margin-top: 30px; }
</style>

<table>
    <tr>
        <td style='width: 30%'>
            <img src='{$logo}' style='width: 90px'><br>
            <strong>ID: {$id}</strong>
        </td>
        <td style='text-align: center; vertical-align: top'><h1>RECIBO DE PAGAMENTO</h1></td>
    </tr>
</table>

<table class='dados' style='margin-top: 30px'>
    <tr><td>DATA DE EMISSÃO:</td><td class='dado'>{$emissao}</td></tr>
</table>

<h2>DADOS DO RESIDENTE</h2>
<table class='dados'>
    <tr><td>NOME:</td><td class='dado'>{$nome}</td></tr>
    <tr><td>NR BI:</td><td class='dado'>{$bi}</td></tr>
    <tr><td>NOME RESIDÊNCIA:</td><td class='dado'>RESIDÊNCIA {$arrendamento['idResidencia']}</td></tr>
</table>

<h2>DETALHES DO PAGAMENTO</h2>
<table class='dados'>
    <tr><td>TIPO:</td><td class='dado'>{$tipo}</td></tr>
    <tr><td>MÊS DE REFERÊNCIA:</td><td class='dado'>{$mes}</td></tr>
    <tr><td>DATA DE PAGAMENTO:</td><td class='dado'>{$data}</td></tr>
    <tr><td>MÉTODO:</td><td class='dado'>{$metodo}</td></tr>
</table>

<div class='total'>VALOR TOTAL PAGO<br>{$valor}</div>
";

$dompdf = new Dompdf();
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

ob_end_clean();
$dompdf->stream("recibo-{$id}.pdf", ["Attachment" => false]);
