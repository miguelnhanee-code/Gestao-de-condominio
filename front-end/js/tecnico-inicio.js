$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=sessao",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        if (dados.id == 1) {
            $(".utilizador strong").text(dados.nome);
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
        const novos = dados.filter(function (pedido) {
            return pedido.estado == "Em análise";
        });
        const rejeitados = dados.filter(function (pedido) {
            return pedido.estado == "Rejeitado";
        });
        const aprovados = dados.filter(function (pedido) {
            return pedido.estado == "Aceite";
        });
        const concluidos = dados.filter(function (pedido) {
            return pedido.estado == "Concluído";
        });

        $("#novos").text(novos.length);
        $("#rejeitados").text(rejeitados.length);
        $("#aprovados").text(aprovados.length);
        $("#concluidos").text(concluidos.length);
    })
    .fail(function () {
        $("#resultado").text("Pedidos não encontrados.");
    });

$("a[href='logout.php']").on("click", function (evento) {
    evento.preventDefault();

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=sessao&funcao=sair",
        method: "POST",
        dataType: "json",
    })
        .done(function (dados) {
            if (dados.id == 1) {
                window.location.href = "login.html";
            } else {
                $("#resultado").text(dados.msg);
            }
        })
        .fail(function () {
            $("#resultado").text("Não foi possível terminar a sessão.");
        });
});