<?php

$conexao = mysqli_connect("localhost", "root", "", "gestaocondominio");

function contarRegistosDashboardResidente($sql, $idUtilizador)
{
    global $conexao;

    if (!$conexao) {
        error_log("Erro no painel do residente: ligação à base de dados indisponível.");
        return null;
    }

    $consulta = mysqli_prepare($conexao, $sql);
    if (!$consulta) {
        error_log("Erro no painel do residente: " . mysqli_error($conexao));
        return null;
    }

    mysqli_stmt_bind_param($consulta, "i", $idUtilizador);
    if (!mysqli_stmt_execute($consulta)) {
        error_log("Erro no painel do residente: " . mysqli_stmt_error($consulta));
        mysqli_stmt_close($consulta);
        return null;
    }

    mysqli_stmt_bind_result($consulta, $total);
    mysqli_stmt_fetch($consulta);
    mysqli_stmt_close($consulta);
    return (int) $total;
}

function contarMensagensDashboardResidente($idUtilizador)
{
    return contarRegistosDashboardResidente(
        "SELECT COUNT(*) FROM mensagem WHERE idUtilizador = ?",
        $idUtilizador
    );
}

function contarPagamentosPendentesDashboardResidente($idUtilizador)
{
    return contarRegistosDashboardResidente(
        "SELECT COUNT(*)
         FROM factura
         INNER JOIN arrendamento ON arrendamento.idArrendamento = factura.idArrendamento
         WHERE arrendamento.idUtilizador = ? AND factura.estado = 'Pendente'",
        $idUtilizador
    );
}

function contarPedidosDashboardResidente($idUtilizador)
{
    return contarRegistosDashboardResidente(
        "SELECT COUNT(*) FROM pedido_manutencao WHERE idUtilizador = ?",
        $idUtilizador
    );
}

function contarDependentesDashboardResidente($idUtilizador)
{
    return contarRegistosDashboardResidente(
        "SELECT COUNT(*) FROM dependente WHERE idUtilizador = ?",
        $idUtilizador
    );
}

function obterResidenciaAtivaDashboardResidente($idUtilizador)
{
    global $conexao;

    if (!$conexao) {
        error_log("Erro no painel do residente: ligação à base de dados indisponível.");
        return false;
    }

    $sql = "SELECT residencia.idResidencia, residencia.tipologia
        FROM arrendamento
        INNER JOIN residencia ON residencia.idResidencia = arrendamento.idResidencia
        WHERE arrendamento.idUtilizador = ? AND arrendamento.estado = 'Ativo'
        ORDER BY arrendamento.idArrendamento DESC
        LIMIT 1";
    $consulta = mysqli_prepare($conexao, $sql);
    if (!$consulta) {
        error_log("Erro no painel do residente: " . mysqli_error($conexao));
        return false;
    }

    mysqli_stmt_bind_param($consulta, "i", $idUtilizador);
    if (!mysqli_stmt_execute($consulta)) {
        error_log("Erro no painel do residente: " . mysqli_stmt_error($consulta));
        mysqli_stmt_close($consulta);
        return false;
    }

    mysqli_stmt_bind_result($consulta, $idResidencia, $tipologia);
    if (!mysqli_stmt_fetch($consulta)) {
        mysqli_stmt_close($consulta);
        return null;
    }

    mysqli_stmt_close($consulta);
    return array(
        'idResidencia' => (int) $idResidencia,
        'tipologia' => $tipologia
    );
}

function listarConsumoMensalDashboardResidente($idResidencia, $inicioPeriodo, $fimPeriodo)
{
    global $conexao;

    if (!$conexao) {
        error_log("Erro no painel do residente: ligação à base de dados indisponível.");
        return false;
    }

    $sql = "SELECT DATE_FORMAT(data_leitura, '%Y-%m') AS mes, SUM(consumo) AS total
        FROM leitura_energia
        WHERE idResidencia = ? AND data_leitura >= ? AND data_leitura < ?
        GROUP BY DATE_FORMAT(data_leitura, '%Y-%m')";
    $consulta = mysqli_prepare($conexao, $sql);
    if (!$consulta) {
        error_log("Erro no painel do residente: " . mysqli_error($conexao));
        return false;
    }

    mysqli_stmt_bind_param($consulta, "iss", $idResidencia, $inicioPeriodo, $fimPeriodo);
    if (!mysqli_stmt_execute($consulta)) {
        error_log("Erro no painel do residente: " . mysqli_stmt_error($consulta));
        mysqli_stmt_close($consulta);
        return false;
    }

    mysqli_stmt_bind_result($consulta, $mes, $total);
    $consumoPorMes = array();
    while (mysqli_stmt_fetch($consulta)) {
        $consumoPorMes[$mes] = (float) $total;
    }

    mysqli_stmt_close($consulta);
    return $consumoPorMes;
}

function listarPagamentosRecentesDashboardResidente($idUtilizador, $limite = 3)
{
    global $conexao;

    if (!$conexao) {
        error_log("Erro no painel do residente: ligação à base de dados indisponível.");
        return false;
    }

    $limite = max(1, (int) $limite);
    $sql = "SELECT factura.tipo, factura.mes_referencia, pagamento.data_pagamento,
            pagamento.valor, pagamento.estado
        FROM pagamento
        INNER JOIN factura ON factura.idFactura = pagamento.idFactura
        INNER JOIN arrendamento ON arrendamento.idArrendamento = factura.idArrendamento
        WHERE arrendamento.idUtilizador = ?
        ORDER BY pagamento.data_pagamento DESC
        LIMIT {$limite}";
    $consulta = mysqli_prepare($conexao, $sql);
    if (!$consulta) {
        error_log("Erro no painel do residente: " . mysqli_error($conexao));
        return false;
    }

    mysqli_stmt_bind_param($consulta, "i", $idUtilizador);
    if (!mysqli_stmt_execute($consulta)) {
        error_log("Erro no painel do residente: " . mysqli_stmt_error($consulta));
        mysqli_stmt_close($consulta);
        return false;
    }

    mysqli_stmt_bind_result($consulta, $tipo, $mesReferencia, $dataPagamento, $valor, $estado);
    $pagamentos = array();
    while (mysqli_stmt_fetch($consulta)) {
        $pagamentos[] = array(
            'tipo' => $tipo,
            'mes_referencia' => $mesReferencia,
            'data_pagamento' => $dataPagamento,
            'valor' => $valor,
            'estado' => $estado
        );
    }

    mysqli_stmt_close($consulta);
    return $pagamentos;
}
