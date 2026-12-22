<?php

include_once(__DIR__ . "/../Model/pagamentoEnergiaModel.php");

$conexao = mysqli_connect("localhost", "root", "", "gestaocondominio");

 

function calcularConsumoKwh($valor)
{
    return $valor / 8.44;
}

function criacaoPagamentoEnergia($pagamento)
{
    global $conexao;
    $sql = "insert into leitura_energia (idResidencia, data_leitura, valorGasto, consumo) values ('{$pagamento->getIdResidencia()}', '{$pagamento->getDataPagamento()}', '{$pagamento->getValor()}', '{$pagamento->getConsumo()}')";
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        // registarAccao("Registou pagamento de energia");
    } else {
        echo "Ocorreu um erro ao gravar os dados: " . mysqli_error($conexao);
    }
}

function listarPagamentosEnergia($idResidencia)
{
    global $conexao;
    $pagamentos = array();
    $sql = "select * from leitura_energia where idResidencia=" . $idResidencia . " order by data_leitura desc";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $pagamento = new PagamentoEnergia(
                $rs['idLeituraEnergia'],
                $rs['idResidencia'],
                $rs['data_leitura'],
                $rs['valorGasto'],
                $rs['consumo']
            );
            array_push($pagamentos, $pagamento);
        }
    }
    return $pagamentos;
}