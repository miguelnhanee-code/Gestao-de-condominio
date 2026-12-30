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
        const pendentes = dados.filter(function (pedido) {
            return pedido.estado == "Em análise";
        });
        $("#pedidos-pendentes").text(pendentes.length);

        const emCurso = dados.filter(function (pedido) {
            return pedido.estado == "Aceite";
        });
        $("#manutencoes-curso").text(emCurso.length);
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
        const livres = dados.filter(function (residencia) {
            return residencia.estado == "Disponível";
        });
        $("#residencias-livres").text(livres.length);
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
        const pendentes = dados.filter(function (factura) {
            return factura.estado == "Pendente";
        });
        $("#pagamentos-pendentes").text(pendentes.length);
    })
    .fail(function () {
        $("#resultado").text("Facturas não encontradas.");
    });