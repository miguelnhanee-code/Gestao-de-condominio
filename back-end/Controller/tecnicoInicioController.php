<?php

include_once(__DIR__ . "/../Model/solicitarManutencaoModel.php");

$conexao = mysqli_connect("localhost", "root", "", "gestaocondominio");

function contarPedidosTecnicoPorEstado($estado)
{
    global $conexao;

    if (!$conexao) {
        error_log("Erro no início do técnico: ligação à base de dados indisponível.");
        return null;
    }

    $consulta = mysqli_prepare($conexao, "SELECT COUNT(*) FROM pedido_manutencao WHERE estado = ?");
    if (!$consulta) {
        error_log("Erro no início do técnico: " . mysqli_error($conexao));
        return null;
    }

    mysqli_stmt_bind_param($consulta, "s", $estado);
    if (!mysqli_stmt_execute($consulta)) {
        error_log("Erro no início do técnico: " . mysqli_stmt_error($consulta));
        mysqli_stmt_close($consulta);
        return null;
    }

    mysqli_stmt_bind_result($consulta, $total);
    mysqli_stmt_fetch($consulta);
    mysqli_stmt_close($consulta);

    return (int) $total;
}

function listarPedidosTecnicoPorMes($inicioPeriodo, $fimPeriodo)
{
    global $conexao;

    if (!$conexao) {
        error_log("Erro no início do técnico: ligação à base de dados indisponível.");
        return false;
    }

    $sql = "SELECT DATE_FORMAT(data_pedido, '%Y-%m') AS mes, COUNT(*) AS total
        FROM pedido_manutencao
        WHERE data_pedido >= ? AND data_pedido < ?
        GROUP BY DATE_FORMAT(data_pedido, '%Y-%m')";
    $consulta = mysqli_prepare($conexao, $sql);
    if (!$consulta) {
        error_log("Erro no início do técnico: " . mysqli_error($conexao));
        return false;
    }

    mysqli_stmt_bind_param($consulta, "ss", $inicioPeriodo, $fimPeriodo);
    if (!mysqli_stmt_execute($consulta)) {
        error_log("Erro no início do técnico: " . mysqli_stmt_error($consulta));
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

function listarPedidosRecentesTecnico($limite = 3)
{
    global $conexao;

    if (!$conexao) {
        error_log("Erro no início do técnico: ligação à base de dados indisponível.");
        return false;
    }

    $limite = max(1, (int) $limite);
    $sql = "SELECT pedido.idPedidoManutencao, utilizador.nome, pedido.idResidencia, pedido.estado, pedido.data_pedido
        FROM pedido_manutencao AS pedido
        LEFT JOIN utilizador ON utilizador.idUtilizador = pedido.idUtilizador
        ORDER BY pedido.data_pedido DESC, pedido.idPedidoManutencao DESC
        LIMIT {$limite}";
    $resultado = mysqli_query($conexao, $sql);
    if (!$resultado) {
        error_log("Erro no início do técnico: " . mysqli_error($conexao));
        return false;
    }

    $pedidos = array();
    while ($linha = mysqli_fetch_assoc($resultado)) {
        $pedidos[] = $linha;
    }

    return $pedidos;
}
