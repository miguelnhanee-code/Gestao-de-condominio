<?php

$conexao = mysqli_connect("localhost", "root", "", "gestaocondominio");

function contarRegistosDashboard($sql)
{
    global $conexao;

    if (!$conexao) {
        error_log("Erro no painel administrativo: ligação à base de dados indisponível.");
        return null;
    }

    $resultado = mysqli_query($conexao, $sql);
    if (!$resultado) {
        error_log("Erro no painel administrativo: " . mysqli_error($conexao));
        return null;
    }

    $linha = mysqli_fetch_assoc($resultado);
    return (int) $linha['total'];
}

function contarPedidosPendentesDashboard()
{
    return contarRegistosDashboard(
        "SELECT COUNT(*) AS total FROM pedido_manutencao WHERE estado = 'Em análise'"
    );
}

function contarResidenciasLivresDashboard()
{
    return contarRegistosDashboard(
        "SELECT COUNT(*) AS total FROM residencia WHERE estado = 'Disponível'"
    );
}

function contarPagamentosPendentesDashboard()
{
    return contarRegistosDashboard(
        "SELECT COUNT(*) AS total FROM pagamento WHERE estado = 'Pendente'"
    );
}

function contarManutencoesAtivasDashboard()
{
    return contarRegistosDashboard(
        "SELECT COUNT(*) AS total FROM pedido_manutencao WHERE estado NOT IN ('Concluído', 'Rejeitado')"
    );
}

function listarPedidosPorMesDashboard($inicioPeriodo, $fimPeriodo)
{
    global $conexao;

    if (!$conexao) {
        error_log("Erro no painel administrativo: ligação à base de dados indisponível.");
        return false;
    }

    $sql = "SELECT DATE_FORMAT(data_pedido, '%Y-%m') AS mes, COUNT(*) AS total
        FROM pedido_manutencao
        WHERE data_pedido >= ? AND data_pedido < ?
        GROUP BY DATE_FORMAT(data_pedido, '%Y-%m')";
    $consulta = mysqli_prepare($conexao, $sql);
    if (!$consulta) {
        error_log("Erro no painel administrativo: " . mysqli_error($conexao));
        return false;
    }

    mysqli_stmt_bind_param($consulta, "ss", $inicioPeriodo, $fimPeriodo);
    if (!mysqli_stmt_execute($consulta)) {
        error_log("Erro no painel administrativo: " . mysqli_stmt_error($consulta));
        mysqli_stmt_close($consulta);
        return false;
    }

    mysqli_stmt_bind_result($consulta, $mes, $total);
    $pedidosPorMes = array();
    while (mysqli_stmt_fetch($consulta)) {
        $pedidosPorMes[$mes] = (int) $total;
    }

    mysqli_stmt_close($consulta);
    return $pedidosPorMes;
}

function listarPagamentosRecentesDashboard($limite = 3)
{
    global $conexao;

    if (!$conexao) {
        error_log("Erro no painel administrativo: ligação à base de dados indisponível.");
        return false;
    }

    $limite = max(1, (int) $limite);
    $sql = "SELECT idFactura, metodo, valor, data_pagamento, estado
        FROM pagamento
        ORDER BY data_pagamento DESC
        LIMIT {$limite}";
    $resultado = mysqli_query($conexao, $sql);
    if (!$resultado) {
        error_log("Erro no painel administrativo: " . mysqli_error($conexao));
        return false;
    }

    $pagamentos = array();
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $pagamentos[] = $linha;
    }

    return $pagamentos;
}
