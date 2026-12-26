$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=utilizador",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        dados.forEach(function (utilizador) {
            $("#lista-utilizadores").append(`
             <tr class="item-utilizador">
                <td><strong>${utilizador.idUtilizador}</strong></td>
                <td class="nome">${utilizador.nome}</td>
                <td class="bi">${utilizador.nr_bi}</td>
                <td class="email">${utilizador.email}</td>
                <td>${utilizador.telefone}</td>
                <td class="perfil">${utilizador.perfil}</td>
                <td>
                    <div class="acoes">
                        <a href="#modal-editar-utilizador" onclick="abrirEdicao(${utilizador.idUtilizador})" class="acao" aria-label="Editar utilizador"><i class="ph ph-pencil-simple"></i></a>
                        <button type="button" onclick="removerUtilizador(${utilizador.idUtilizador})" class="acao acao--remover" aria-label="Remover utilizador"><i class="ph ph-trash"></i></button>
                    </div>
                </td>
            </tr> `);
        });
    })
    .fail(function () {
        $("#resultado").text("Utilizadores não encontrados.");
    });

function abrirEdicao(id) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=utilizador&funcao=id&id=" + id,
        method: "GET",
        dataType: "json",
    })
        .done(function (utilizador) {
            $("#editar-id").val(utilizador.idUtilizador);
            $("#editar-nome").val(utilizador.nome);
            $("#editar-bi").val(utilizador.nr_bi);
            $("#editar-email").val(utilizador.email);
            $("#editar-telefone").val(utilizador.telefone);
            $("#editar-perfil").val(utilizador.perfil);
        })
        .fail(function () {
            $("#editar-resultado").text("Utilizador não encontrado.");
        });
}

$("#form-editar").on("submit", function (evento) {
    evento.preventDefault();

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=utilizador&funcao=editar&id=" + $("#editar-id").val(),
        method: "POST",
        data: $(this).serialize(),
        dataType: "json",
    })
        .done(function (dados) {
            alert(dados.msg);
            location.hash = "fechar";
            location.reload();
        })
        .fail(function () {
            $("#editar-resultado").text("Não foi possível actualizar o utilizador.");
        });
});

function removerUtilizador(id) {
    if (!confirm("Tem a certeza que deseja remover este utilizador?")) return;

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=utilizador&funcao=apagar&id=" + id,
        method: "POST",
        dataType: "json",
    })
        .done(function (dados) {
            alert(dados.msg);
            location.reload();
        })
        .fail(function () {
            $("#resultado").text("Não foi possível remover o utilizador.");
        });
}

$(".campo--pesquisa").on("input", function () {
    let termoPesquisa = $(this).val().toLowerCase();

    $("#lista-utilizadores .item-utilizador").each(function () {
        let conteudo = $(this).find(".nome, .bi, .email, .perfil").text().toLowerCase();

        if (conteudo.includes(termoPesquisa)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});