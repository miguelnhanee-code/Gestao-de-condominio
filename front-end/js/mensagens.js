$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=mensagem",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        if (dados.length == 0) {
            $("#lista-mensagens").append(`<p>SEM NENHUMA MENSAGEM REGISTADA</p>`);
        }

        dados.forEach(function (mensagem) {
            $("#lista-mensagens").append(`
             <article class="mensagem-cartao">
                <div class="mensagem-cartao__avatar" aria-hidden="true">A</div>
                <div class="mensagem-cartao__conteudo">
                    <strong>Administracao</strong>
                    <span>Tipo: ${mensagem.tipo}</span>
                </div>
                <a class="botao botao--pequeno" href="#modal-mensagem" onclick="abrirMensagem(${mensagem.idMensagem})">Ver Mensagem</a>
            </article> `);
        });
    })
    .fail(function () {
        $("#lista-mensagens").append(`<p>Mensagens não encontradas.</p>`);
    });

function abrirMensagem(id) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=mensagem&funcao=id&id=" + id,
        method: "GET",
        dataType: "json",
    })
        .done(function (mensagem) {
            $("#mensagem-titulo").text(mensagem.tipo);
            $("#mensagem-conteudo").text(mensagem.conteudo);
        })
        .fail(function () {
            $("#mensagem-titulo").text("Erro");
            $("#mensagem-conteudo").text("Mensagem não encontrada.");
        });
}