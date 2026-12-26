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

        listarArrendamentos();
    })
    .fail(function () {
        $("#resultado").text("Utilizadores não encontrados.");
    });

function listarArrendamentos() {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=arrendamento",
        method: "GET",
        dataType: "json",
    })
        .done(function (dados) {
            if (dados.length == 0) {
                $("#lista-arrendamentos").append(`<tr><td colspan="6">SEM NENHUM ARRENDAMENTO REGISTADO</td></tr>`);
            }

            dados.forEach(function (arrendamento) {
                $("#lista-arrendamentos").append(`
                 <tr class="item-arrendamento">
                    <td>${arrendamento.idArrendamento}</td>
                    <td class="utilizador-nome">${nomesUtilizadores[arrendamento.idUtilizador]}</td>
                    <td class="residencia">Residência ${arrendamento.idResidencia}</td>
                    <td class="data">${arrendamento.data_arrendamento}</td>
                    <td class="estado">${arrendamento.estado}</td>
                    <td>
                        <div class="acoes">
                            <a href="#modal-editar-arrendamento" onclick="abrirEdicao(${arrendamento.idArrendamento})" class="acao" aria-label="Editar arrendamento"><i class="ph ph-pencil-simple"></i></a>
                            <button type="button" onclick="removerArrendamento(${arrendamento.idArrendamento})" class="acao acao--remover" aria-label="Remover arrendamento"><i class="ph ph-trash"></i></button>
                        </div>
                    </td>
                </tr> `);
            });
        })
        .fail(function () {
            $("#resultado").text("Arrendamentos não encontrados.");
        });
}

function abrirEdicao(id) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=arrendamento&funcao=id&id=" + id,
        method: "GET",
        dataType: "json",
    })
        .done(function (arrendamento) {
            $("#editar-id").val(arrendamento.idArrendamento);
            $("#editar-data").val(arrendamento.data_arrendamento);
            $("#editar-estado").val(arrendamento.estado);
        })
        .fail(function () {
            alert("Arrendamento não encontrado.");
        });
}

$("#form-editar").on("submit", function (evento) {
    evento.preventDefault();

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=arrendamento&funcao=editar&id=" + $("#editar-id").val(),
        method: "POST",
        data: $(this).serialize(),
        dataType: "json",
    })
        .done(function (dados) {
            alert(dados.msg);
            location.hash = "";
            location.reload();
        })
        .fail(function () {
            alert("Não foi possível actualizar o arrendamento.");
        });
});

function removerArrendamento(id) {
    if (!confirm("Tem a certeza que deseja remover este arrendamento?")) return;

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=arrendamento&funcao=apagar&id=" + id,
        method: "POST",
        dataType: "json",
    })
        .done(function (dados) {
            alert(dados.msg);
            location.reload();
        })
        .fail(function () {
            $("#resultado").text("Não foi possível remover o arrendamento.");
        });
}

$("#pesquisa").on("input", function () {
    let termoPesquisa = $(this).val().toLowerCase();
    $("#lista-arrendamentos .item-arrendamento").each(function () {
        let conteudo = $(this).find(".utilizador-nome, .residencia, .data, .estado").text().toLowerCase();
        if (conteudo.includes(termoPesquisa)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});