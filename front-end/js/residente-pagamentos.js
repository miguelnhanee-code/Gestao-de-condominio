let filtroTipo = "";

$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=sessao",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        if (dados.id != 1) {
            $("#resultado").text("Inicie sessão para consultar os seus pagamentos.");
            return;
        }

        $("#idUtilizador").val(dados.idUtilizador);
        $.ajax({
            url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=arrendamento",
            method: "GET",
            dataType: "json",
        })
            .done(function (arrendamentos) {
                const meus = arrendamentos
                    .filter(function (arrendamento) {
                        return arrendamento.idUtilizador == dados.idUtilizador;
                    })
                    .map(function (arrendamento) {
                        return arrendamento.idArrendamento;
                    });

                listarFacturas(meus);
            })
            .fail(function () {
                $("#resultado").text("Arrendamento não encontrado.");
            });
    })
    .fail(function () {
        $("#resultado").text("Não foi possível verificar a sessão.");
    });

function listarFacturas(meus) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=factura",
        method: "GET",
        dataType: "json",
    })
        .done(function (dados) {
            const facturas = {};

            dados.forEach(function (factura) {
                if (meus.includes(factura.idArrendamento)) {
                    facturas[factura.idFactura] = factura;
                }
            });

            listarPagamentos(facturas);
        })
        .fail(function () {
            $("#resultado").text("Facturas não encontradas.");
        });
}

function listarPagamentos(facturas) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pagamento",
        method: "GET",
        dataType: "json",
    })
        .done(function (dados) {
            dados.forEach(function (pagamento) {
                const factura = facturas[pagamento.idFactura];
                if (!factura) return;

                $("#lista-pagamentos").append(`
                 <tr class="item-pagamento">
                    <td>${pagamento.idPagamento}</td>
                    <td class="data">${pagamento.data_pagamento}</td>
                    <td class="metodo">${pagamento.metodo}</td>
                    <td class="mes">${factura.mes_referencia}</td>
                    <td class="valor">${pagamento.valor} MT</td>
                    <td class="situacao">${pagamento.estado}</td>
                    <td class="tipo">${factura.tipo}</td>
                    <td><a class="botao botao--pequeno" target="_blank" href="http://localhost/Gestao-de-condominio/back-end/api/recibo_pdf.php?id=${pagamento.idPagamento}">Visualizar<br>recibo</a></td>
                </tr> `);
            });

            if ($(".item-pagamento").length == 0) {
                $("#lista-pagamentos").append(`<tr><td colspan="8">SEM NENHUM PAGAMENTO REGISTADO</td></tr>`);
            }
        })
        .fail(function () {
            $("#resultado").text("Pagamentos não encontrados.");
        });
}

function filtrarPagamentos() {
    let termoPesquisa = $("#pesquisa").val().toLowerCase();

    $("#lista-pagamentos .item-pagamento").each(function () {
        let conteudo = $(this).find(".data, .metodo, .mes, .valor, .situacao, .tipo").text().toLowerCase();
        let tipo = $(this).find(".tipo").text();

        if (conteudo.includes(termoPesquisa) && (filtroTipo == "" || tipo == filtroTipo)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
}

$("#pesquisa").on("input", filtrarPagamentos);


$("#form-pagamento").on("submit", function (evento) {
    evento.preventDefault();

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pagamento&funcao=gravar",
        method: "POST",
        data: $(this).serialize(),
        dataType: "json",
    })
        .done(function (dados) {
            alert(dados.msg);

            if (dados.id == 1) {
                location.hash = "";
                location.reload();
            }
        })
        .fail(function () {
            alert("Não foi possível efectuar o pagamento.");
        });
});