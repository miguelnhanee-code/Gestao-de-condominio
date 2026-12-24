
<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/pagamentoEnergiaModel.php");

function calcularConsumoKwh($valor)
{
    return $valor / 8.44;
}

function criacaoPagamentoEnergia($pagamento)
{
    $resultado = $pagamento->save();

    if ($resultado) {
        echo "Pagamento de energia inserido";
    } else {
        echo "Ocorreu um erro ao gravar os dados";
    }

    return $resultado;
}

function listarPagamentosEnergia($idResidencia)
{
    $pagamentos = PagamentoEnergia::getByResidencia($idResidencia);
    return $pagamentos;
}
