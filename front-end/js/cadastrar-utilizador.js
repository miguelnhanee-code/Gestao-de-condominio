$("form").on("submit", function (evento) {
    evento.preventDefault();
    const formulario = this;

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=utilizador&funcao=gravar",
        method: "POST",
        data: $(formulario).serialize(),
        dataType: "json",
    })
        .done(function (dados) {
            $("#resultado").text(dados.msg);

            if (dados.id == 1) {
                formulario.reset();
            }
        })
        .fail(function (xhr) {
            console.log(xhr.status, xhr.responseText);
            $("#resultado").text("Não foi possível registar o utilizador.");
        });
});