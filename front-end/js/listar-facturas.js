$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=factura",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        if (dados.length == 0) {
            $("#lista-facturas").append(`<tr><td colspan="5">SEM NENHUMA FACTURA REGISTADA</td></tr>`);
        }

        dados.forEach(function (factura) {
            $("#lista-facturas").append(`
             <tr class="item-factura">
                <td class="valor">${factura.valor} MT</td>
                <td class="situacao"><span class="estado">${factura.estado}</span></td>
                <td class="mes">${factura.mes_referencia}</td>
                <td class="tipo">${factura.tipo}</td>
                <td><a class="botao botao--pequeno" target="_blank" href="http://localhost/Gestao-de-condominio/back-end/api/factura_pdf.php?id=${factura.idFactura}">Ver PDF</a></td>
            </tr> `);
        });
    })
    .fail(function () {
        $("#resultado").text("Facturas não encontradas.");
    });

$(".campo--pesquisa").on("input", function () {
    let termoPesquisa = $(this).val().toLowerCase();

    $("#lista-facturas .item-factura").each(function () {
        let conteudo = $(this).find(".valor, .situacao, .mes, .tipo").text().toLowerCase();

        if (conteudo.includes(termoPesquisa)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});

$("#gerar-rendas").on("click", function () {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=factura&funcao=gerarRendas",
        method: "POST",
        dataType: "json",
    })
        .done(function (dados) {
            alert(dados.msg);
            location.reload();
        })
        .fail(function () {
            $("#resultado").text("Não foi possível gerar as rendas.");
        });
});
