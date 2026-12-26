let nomesUtilizadores = {};

$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=utilizador",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        dados.forEach(function (utilizador) {
            nomesUtilizadores[utilizador.idUtilizador] = utilizador.nome;
        });

        listarPedidos();
    })
    .fail(function () {
        $("#resultado").text("Utilizadores não encontrados.");
    });

function listarPedidos() {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pedidoManutencao",
        method: "GET",
        dataType: "json",
    })
        .done(function (dados) {
            if (dados.length == 0) {
                $("#lista-pedidos").append(`<tr><td colspan="5">SEM NENHUM PEDIDO REGISTADO</td></tr>`);
            }

            dados.forEach(function (pedido) {

                $("#lista-pedidos").append(`
                 <tr class="item-pedido">
                    <td>${pedido.idPedidoManutencao}</td>
                    <td class="utilizador-nome">${nomesUtilizadores[pedido.idUtilizador]}</td>
                    <td class="residencia">Residência ${pedido.idResidencia}</td>
                    <td class="data">${ pedido.data_pedido}</td>
                    <td class="situacao">${pedido.estado}</td>
                </tr> `);
            });
        })
        .fail(function () {
            $("#resultado").text("Pedidos não encontrados.");
        });
}

$("#pesquisa").on("input", function () {
    let termoPesquisa = $(this).val().toLowerCase();

    $("#lista-pedidos .item-pedido").each(function () {
        let conteudo = $(this).find(".utilizador-nome, .residencia, .data, .situacao").text().toLowerCase();

        if (conteudo.includes(termoPesquisa)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});