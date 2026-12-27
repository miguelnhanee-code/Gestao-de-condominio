const idResidencia = new URLSearchParams(window.location.search).get("id");

$("#idResidencia").val(idResidencia);
$(".voltar").attr("href", "casa.html?id=" + idResidencia);

$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=residencia&funcao=id&id=" + idResidencia,
    method: "GET",
    dataType: "json",
})
    .done(function (residencia) {
        $("#resumo-residencia").text(residencia.tipologia + " · Residência " + residencia.idResidencia);
        $("#taxa").text(residencia.valorMensal);
        $("#valor-pagamento").val(Number(residencia.valorMensal));
    })
    .fail(function () {
        $("#resultado").text("Residência não encontrada.");
    });

$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=sessao",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        if (dados.id != 1) {
            window.location.href = "login.html?arrendar=" + idResidencia;
        } else if (dados.temResidencia) {
            window.location.href = "residente-inicio.html";
        } else {
            $("#resumo-arrendatario").text(dados.nome);
        }
    })
    .fail(function () {
        $("#resultado").text("Não foi possível verificar a sessão.");
    });

$("#form-renda").on("submit", function (evento) {
    evento.preventDefault();

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=arrendamento&funcao=arrendar",
        method: "POST",
        data: $(this).serialize(),
        dataType: "json",
    })
        .done(function (dados) {
            if (dados.semSessao) {
                window.location.href = "login.html?arrendar=" + idResidencia;
                return;
            }

            if (dados.id == 1) {
                alert(dados.msg);
                window.location.href = "residente-inicio.html";
            } else {
                $("#resultado").text(dados.msg);
            }
        })
        .fail(function () {
            $("#resultado").text("Não foi possível efectuar o pagamento.");
        });
});