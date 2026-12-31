$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=sessao",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        if (dados.id == 1) {
            $("#nome-tecnico").text(dados.nome);
            $("#titulo-boas-vindas").text("Olá, " + dados.nome + "!");
        }
    });

$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pedidoManutencao",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        $("#novos").text(contarPorEstado(dados, "Em análise"));
        $("#rejeitados").text(contarPorEstado(dados, "Rejeitado"));
        $("#aprovados").text(contarPorEstado(dados, "Aceite"));
        $("#concluidos").text(contarPorEstado(dados, "Concluído"));

        listarHistorico(dados);
    })
    .fail(function () {
        $("#resultado").text("Pedidos não encontrados.");
    });

function contarPorEstado(pedidos, estado) {
    return pedidos.filter(function (pedido) {
        return pedido.estado == estado;
    }).length;
}

function listarHistorico(pedidos) {
    if (pedidos.length == 0) {
        return;
    }

    $(".pedidos-historico__lista").empty();

    // os mais recentes primeiro
    pedidos.sort(function (a, b) {
        return b.data_pedido.localeCompare(a.data_pedido) || b.idPedidoManutencao - a.idPedidoManutencao;
    });

    pedidos.forEach(function (pedido) {
        const data = pedido.data_pedido.split("-").reverse().join("/");

        $(".pedidos-historico__lista").append(`
         <article class="pedidos-historico__item">
            <span>${pedido.categoria} - Residência ${pedido.idResidencia}</span>
            <span>${data}</span>
            <span>${pedido.estado}</span>
        </article> `);
    });
}