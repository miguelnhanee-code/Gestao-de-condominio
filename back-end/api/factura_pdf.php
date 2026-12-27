<?php

ob_start();

require_once(__DIR__ . "/../../vendor/autoload.php");
require_once(__DIR__ . "/bd.php");
require_once(__DIR__ . "/../Model/facturaModel.php");
require_once(__DIR__ . "/../Model/arrendamentoModel.php");
require_once(__DIR__ . "/../Model/utilizador.php");
require_once(__DIR__ . "/../Model/leituraAguaModel.php");

use Dompdf\Dompdf;

$id = (int) ($_GET['id'] ?? 0);
$factura = Factura::getFacturaById($id);

if (!$factura) {
    exit("Factura não encontrada");
}

$arrendamento = Arrendamento::getArrendamentoById($factura['idArrendamento']);
$utilizador = Utilizador::getUtilizadorById($arrendamento['idUtilizador']);

$titulo = $factura['tipo'] == 'Água' ? 'FACTURA DE ÁGUA' : 'FACTURA DE RENDA';
$emissao = date('d/m/Y', strtotime($factura['data_emissao']));
$nome = htmlspecialchars(mb_strtoupper($utilizador['nome']));
$bi = htmlspecialchars($utilizador['nr_bi']);
$residencia = "RESIDÊNCIA " . $arrendamento['idResidencia'];
$mes = htmlspecialchars($factura['mes_referencia']);
$valor = number_format($factura['valor'], 2, ',', '.') . " MT";
$estado = htmlspecialchars(mb_strtoupper($factura['estado']));

// Só as facturas de água têm leituras
$linhaLeitura = "";
$linhaAnterior = "";

if (!empty($factura['idLeituraAgua'])) {
    $leitura = LeituraAgua::getLeituraAguaById($factura['idLeituraAgua']);
    $anterior = LeituraAgua::getLeituraAnterior($leitura['idResidencia'], $leitura['data_leitura']);

    $linhaLeitura = "<tr><td>LEITURA:</td><td class='dado'>{$leitura['leitura']}</td></tr>";
    $linhaAnterior = "<tr><td>LEITURA ANTERIOR:</td><td class='dado'>{$anterior}</td></tr>";
}

// O logótipo vai dentro do próprio HTML
$logo = "data:image/png;base64," . base64_encode(file_get_contents(__DIR__ . "/../../front-end/assets/img/logo.png"));

$html = "
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #000; margin: 10px 20px; }
    table { width: 100%; border-collapse: collapse; }
    td { padding: 5px 0; }
    h1 { font-size: 24px; margin: 0; }
    h2 { font-size: 16px; margin: 35px 0 12px; }
    .dados td { padding-left: 18px; }
    .dados td.dado { text-align: right; padding-right: 40px; }
</style>

<table>
    <tr>
        <td style='width: 30%'>
            <img src='{$logo}' style='width: 90px'><br>
            <strong>ID: {$id}</strong>
        </td>
        <td style='text-align: center; vertical-align: top'><h1>{$titulo}</h1></td>
    </tr>
</table>

<table class='dados' style='margin-top: 30px'>
    <tr><td>DATA DE EMISSÃO:</td><td class='dado'>{$emissao}</td></tr>
</table>

<h2>DADOS DO RESIDENTE</h2>
<table class='dados'>
    <tr><td>NOME:</td><td class='dado'>{$nome}</td></tr>
    <tr><td>NR BI:</td><td class='dado'>{$bi}</td></tr>
    <tr><td>NOME RESIDÊNCIA:</td><td class='dado'>{$residencia}</td></tr>
</table>

<h2>DETALHES DA FACTURA</h2>
<table class='dados'>
    {$linhaLeitura}
    <tr><td>MÊS DE REFERÊNCIA:</td><td class='dado'>{$mes}</td></tr>
    {$linhaAnterior}
    <tr><td>VALOR:</td><td class='dado'>{$valor}</td></tr>
</table>

<h2>ESTADO: {$estado}</h2>
";

$dompdf = new Dompdf();
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

ob_end_clean();
$dompdf->stream("factura-{$id}.pdf", ["Attachment" => false]);