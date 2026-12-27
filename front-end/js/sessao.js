const arrendar = new URLSearchParams(window.location.search).get("arrendar");

// mantém a casa escolhida ao trocar entre "Criar conta" e "Iniciar sessão"
if (arrendar) {
    $(".abas a").each(function () {
        $(this).attr("href", $(this).attr("href") + "?arrendar=" + arrendar);
    });
}

function irParaDestino(dados) {
    if (dados.perfil == "Administrador") {
        window.location.href = "admin-inicio.html";
    } else if (dados.perfil == "Tecnico") {
        window.location.href = "tecnico-inicio.html";
    } else if (dados.temResidencia) {
        window.location.href = "residente-inicio.html";
    } else if (arrendar) {
        window.location.href = "pagamentoRenda.html?id=" + arrendar;
    } else {
        window.location.href = "landingpage.html";
    }
}

// quem já tem sessão não precisa de voltar a entrar
$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=sessao",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        if (dados.id == 1) {
            irParaDestino(dados);
        }
    });

$("#form-login, #form-conta").on("submit", function (evento) {
    evento.preventDefault();
    const funcao = this.id == "form-login" ? "entrar" : "criarConta";

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=sessao&funcao=" + funcao,
        method: "POST",
        data: $(this).serialize(),
        dataType: "json",
    })
        .done(function (dados) {
            if (dados.id == 1) {
                irParaDestino(dados);
            } else {
                $("#resultado").text(dados.msg);
            }
        })
        .fail(function () {
            $("#resultado").text("Não foi possível iniciar a sessão.");
        });
});