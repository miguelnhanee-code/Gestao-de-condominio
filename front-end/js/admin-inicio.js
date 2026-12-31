$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=sessao",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        if (dados.id == 1) {
            $("#titulo-boas-vindas").text("Olá, " + dados.nome + " !");
        } else {
            $("#resultado").text(dados.msg);
        }
    })
    .fail(function () {
        $("#resultado").text("Não foi possível verificar a sessão.");
    });

$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pedidoManutencao",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        $("#pedidos-pendentes").text(dados.filter(pedido => pedido.estado == "Em análise").length);
        $("#manutencoes-curso").text(dados.filter(pedido => pedido.estado == "Aceite").length);

        const meses = ["Jan", "Fev", "Mar", "Abr", "Mai", "Jun", "Jul", "Ago", "Set", "Out", "Nov", "Dez"];
        const hoje = new Date();
        const valores = [];


        for (let i = 6; i >= 0; i--) {
            const data = new Date(hoje.getFullYear(), hoje.getMonth() - i, 1);
        const mes = data.getFullYear() + "-" + String(data.getMonth() + 1).padStart(2, "0");

            valores.push({
                mes: meses[data.getMonth()],
                total: dados.filter(pedido => pedido.data_pedido.startsWith(mes)).length
            });

        }

        valores.forEach(function (item, indice) {
            $("#grafico-manutencoes .grafico__area").append(`
            <div class="barra-grupo">
                <div class="barra ${indice == 6 ? "barra--ativa" : ""}" style="--altura: ${item.total * 10}%">
                    <span>${item.total}</span>
                </div>
                <small>${item.mes}</small>
            </div>
        `);
        });
    })
    .fail(function () {
        $("#resultado").text("Pedidos não encontrados.");
    });


$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=residencia",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        $("#residencias-livres").text(dados.filter(residencia => residencia.estado == "Disponível").length);
    })
    .fail(function () {
        $("#resultado").text("Residências não encontradas.");
    });


$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=factura",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        $("#pagamentos-pendentes").text(dados.filter(factura => factura.estado == "Pendente").length);
    })
    .fail(function () {
        $("#resultado").text("Facturas não encontradas.");
    });



$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pagamento",
    method: "GET",
    dataType: "json",
})
.done(function (dados) {
    dados = dados.filter(pagamento => pagamento.idFactura != null && pagamento.valor > 0);

    if (dados.length == 0) {
        $("#lista-pagamentos").append("<p>Não há pagamentos registados.</p>");
        return;
    }

    dados.sort((a, b) => b.data_pagamento.localeCompare(a.data_pagamento) || b.idPagamento - a.idPagamento);

    dados.slice(0, 3).forEach(function (pagamento) {
        $("#lista-pagamentos").append(`
            <article class="venda">
                <div class="venda__miniatura venda__miniatura--verde">
                    <i class="ph ph-money" aria-hidden="true"></i>
                </div>
                <div class="venda__dados">
                    <strong>Factura #${pagamento.idFactura}</strong>
                    <span>${pagamento.metodo} · ${pagamento.data_pagamento} · ${pagamento.estado}</span>
                </div>
                <span class="venda__valor">${pagamento.valor} MT</span>
            </article>
        `);
    });
})
.fail(function () {
    $("#resultado").text("Pagamentos não encontrados.");
});