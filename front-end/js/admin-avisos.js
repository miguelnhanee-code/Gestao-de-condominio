function validarObrigatorio(valor, campo) {
    if (valor.trim() == "") {
        throw new Error(campo + " NÃO FOI PREENCHIDO");
    }
}

function validarCampo(elemento) {
    $(elemento).next(".erro").remove();

    const valor = $(elemento).val() || "";
    const campo = $("label[for='" + elemento.id + "']").text().trim().toUpperCase();
    try {
        validarObrigatorio(valor, campo);

        if (elemento.id == "conteudo-mensagem" || elemento.id == "editar-conteudo") {
            if (valor.trim().length < 100) {
                throw new Error("A MENSAGEM DEVE TER NO MÍNIMO 100 CARACTERES");
            }
        }
        return true;
    } catch (erro) {
        $(elemento).after(`<span class="erro" style="color: red">${erro.message}</span>`);
        return false;
    }
}

$("#form-mensagem .campo, #form-editar .campo").on("blur", function () {
    validarCampo(this);
});
$("#form-mensagem .campo, #form-editar .campo").on("input", function () {
    if ($(this).next(".erro").length) {
        validarCampo(this);
    }
});

$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=mensagem",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        if (dados.length == 0) {
            $("#lista-mensagens").append(`<tr><td colspan="5">SEM NENHUMA MENSAGEM REGISTADA</td></tr>`);
        }

        dados.forEach(function (mensagem) {

            $("#lista-mensagens").append(`
                <tr>
                    <td>${mensagem.idMensagem}</td>
                    <td>${mensagem.tipo}</td>
                    <td>${mensagem.conteudo}</td>
                    <td>${ mensagem.data_envio}</td>
                    <td>
                        <div class="acoes">
                            <a href="#modal-editar-mensagem" onclick="abrirEdicao(${mensagem.idMensagem})" class="acao" aria-label="Editar mensagem">
                                <i class="ph ph-pencil-simple"></i>
                            </a>
                            <button type="button" onclick="removerMensagem(${mensagem.idMensagem})" class="acao acao--remover" aria-label="Eliminar mensagem">
                                <i class="ph ph-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `);
        });
    })
    .fail(function () {
        $("#resultado").text("Mensagens não encontradas.");
    });

$("#form-mensagem").on("submit", function (evento) {
    evento.preventDefault();

    let valido = true;

    $(this).find(".campo").each(function () {
        if (!validarCampo(this)) {
            valido = false;
        }
    });

    if (!valido) return;

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=mensagem&funcao=gravar",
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
            alert("Não foi possível enviar a mensagem.");
        });
});

function abrirEdicao(id) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=mensagem&funcao=id&id=" + id,
        method: "GET",
        dataType: "json",
    })
        .done(function (mensagem) {
            $("#editar-id").val(mensagem.idMensagem);
            $("#editar-tipo").val(mensagem.tipo);
            $("#editar-conteudo").val(mensagem.conteudo);
        })
        .fail(function () {
            alert("Mensagem não encontrada.");
        });
}

$("#form-editar").on("submit", function (evento) {
    evento.preventDefault();

    let valido = true;

    $(this).find(".campo").each(function () {
        if (!validarCampo(this)) {
            valido = false;
        }
    });

    if (!valido) return;

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=mensagem&funcao=editar&id=" + $("#editar-id").val(),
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
            alert("Não foi possível actualizar a mensagem.");
        });
});

function removerMensagem(id) {
    if (!confirm("Tem a certeza que deseja eliminar esta mensagem?")) return;

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=mensagem&funcao=apagar&id=" + id,
        method: "POST",
        dataType: "json",
    })
        .done(function (dados) {
            alert(dados.msg);
            location.reload();
        })
        .fail(function () {
            $("#resultado").text("Não foi possível eliminar a mensagem.");
        });
}