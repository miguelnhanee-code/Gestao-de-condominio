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
                $("#resultado").text("Arrendamentos não encontrados.");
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
            const facturas = dados.filter(function (factura) {
                return meus.includes(factura.idArrendamento);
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
            $("#lista-pagamentos").empty();

            facturas.forEach(function (factura) {
                const pagamento = dados.find(function (item) {
                    return item.idFactura == factura.idFactura;
                });

                if (pagamento) {
                    $("#lista-pagamentos").append(`
                        <tr class="item-pagamento">
                            <td>${pagamento.idPagamento}</td>
                            <td class="data">${pagamento.data_pagamento}</td>
                            <td class="metodo">${pagamento.metodo}</td>
                            <td class="mes">${factura.mes_referencia}</td>
                            <td class="valor">${pagamento.valor} MT</td>
                            <td class="situacao">${pagamento.estado}</td>
                            <td class="tipo">${factura.tipo}</td>
                            <td>
                                <a class="botao botao--pequeno"
                                   target="_blank"
                                   href="http://localhost/Gestao-de-condominio/back-end/api/recibo_pdf.php?id=${pagamento.idPagamento}">
                                    Visualizar<br>recibo
                                </a>
                            </td>
                        </tr>
                    `);
                } else {
                    $("#lista-pagamentos").append(`
                        <tr class="item-pagamento">
                            <td>${factura.idFactura}</td>
                            <td class="data">-</td>
                            <td class="metodo">-</td>
                            <td class="mes">${factura.mes_referencia}</td>
                            <td class="valor">${factura.valor} MT</td>
                            <td class="situacao">${factura.estado}</td>
                            <td class="tipo">${factura.tipo}</td>
                            <td>
                                <a href="#modal-pagamento"
                                   class="botao botao--pequeno pagar-factura"
                                   data-id="${factura.idFactura}"
                                   data-valor="${factura.valor}"
                                   data-tipo="${factura.tipo}">
                                    Pagar
                                </a>
                            </td>
                        </tr>
                    `);
                }
            });

            if ($("#lista-pagamentos .item-pagamento").length == 0) {
                $("#lista-pagamentos").append(`
                    <tr>
                        <td colspan="8">SEM NENHUMA FACTURA REGISTADA</td>
                    </tr>
                `);
            }
        })
        .fail(function () {
            $("#resultado").text("Pagamentos não encontrados.");
        });
}


// Seleccionar a factura para efectuar o pagamento
$("#lista-pagamentos").on("click", ".pagar-factura", function () {
    $("#idFactura").val($(this).data("id"));
    $("#valor-pagamento").val($(this).data("valor"));
    $("#tipo-pagamento").val($(this).data("tipo"));
});


// Pesquisa de pagamentos e facturas
$("#pesquisa").on("input", function () {
    let termoPesquisa = $(this).val().toLowerCase();

    $("#lista-pagamentos .item-pagamento").each(function () {
        let conteudo = $(this).text().toLowerCase();

        if (conteudo.includes(termoPesquisa)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});


// Registar pagamento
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

    // .fail(function (erro) {
    //     console.log("Estado:", erro.status);
    //     console.log("Erro:", erro.statusText);
    //     console.log("Resposta do servidor:", erro.responseText);

    //     alert("Erro ao efectuar pagamento. Verifique a consola (F12).");
    // });
});
