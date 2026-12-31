function validarObrigatorio(valor, campo) {
    if (valor.trim() == "") {
        throw new Error(campo + " NÃO FOI PREENCHIDO");
    }
}

function validarLeitura(valor, campo) {
    validarObrigatorio(valor, campo);

    if (valor < 0) {
        throw new Error("A LEITURA NÃO PODE SER NEGATIVA");
    }

    if (valor.trim().length > 5) {
        throw new Error("LEITURA INVÁLIDA");
    }
}

function validarCampo(elemento) {
    const valor = $(elemento).val() || "";
    const campo = $("label[for='" + elemento.id + "']").text().trim().toUpperCase();

    $(elemento).next(".erro").remove();

    try {
        if (elemento.name == "leitura") {
            validarLeitura(valor, campo);
        } else {
            validarObrigatorio(valor, campo);
        }

        return true;
    } catch (erro) {
        $(elemento).after(`<span class="erro" style="color: red">${erro.message}</span>`);
        return false;
    }
}

$("#form-nova, #form-editar").attr("novalidate", "novalidate");

$("#form-nova .campo, #form-editar .campo").on("blur", function () {
    validarCampo(this);
});

$("#form-nova .campo, #form-editar .campo").on("input change", function () {
    if ($(this).next(".erro").length > 0) {
        validarCampo(this);
    }
});

$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=residencia",
    method: "GET",
    dataType: "json",
})
.done(function (dados) {
    dados.forEach(function (residencia) {
        $(".select-residencia").append(`<option value="${residencia.idResidencia}">Residência ${residencia.idResidencia}</option>`);
    });
})
.fail(function () {
    $("#resultado").text("Residências não encontradas.");
});

$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=leituraAgua",
    method: "GET",
    dataType: "json",
})
.done(function (dados) {
    if (dados.length == 0) {
        $("#lista-leituras").append(`<tr><td colspan="6">SEM NENHUMA LEITURA REGISTADA</td></tr>`);
    }

    dados.forEach(function (leitura) {
        $("#lista-leituras").append(`
            <tr class="item-leitura">
                <td>${leitura.idLeituraAgua}</td>
                <td class="residencia">Residência ${leitura.idResidencia}</td>
                <td class="data">${leitura.data_leitura}</td>
                <td class="valor">${leitura.leitura}</td>
                <td class="custo">${leitura.custo}</td>
                <td>
                    <div class="acoes">
                        <a href="#modal-editar-leitura" onclick="abrirEdicao(${leitura.idLeituraAgua})" class="acao" aria-label="Editar leitura"><i class="ph ph-pencil-simple"></i></a>
                        <button type="button" onclick="removerLeitura(${leitura.idLeituraAgua})" class="acao acao--remover" aria-label="Remover leitura"><i class="ph ph-trash"></i></button>
                    </div>
                </td>
            </tr>
        `);
    });
})
.fail(function () {
    $("#resultado").text("Leituras não encontradas.");
});

$("#form-nova").on("submit", function (evento) {
    evento.preventDefault();

    let valido = true;

    $(this).find(".campo").each(function () {
        if (!validarCampo(this)) {
            valido = false;
        }
    });

    if (!valido) return;

    const hoje = new Date();
    const data = hoje.getFullYear() + "-" + (hoje.getMonth() + 1) + "-" + hoje.getDate();
    const dados = $(this).serialize() + "&data_leitura=" + data;

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=leituraAgua&funcao=gravar",
        method: "POST",
        data: dados,
        dataType: "json",
    })
    .done(function (dados) {
        alert(dados.msg);
        location.hash = "";
        location.reload();
    })
    .fail(function (erro) {
        console.log(erro.responseText);
        alert("A leitura foi registada, mas ocorreu um erro na resposta do servidor.");
        location.hash = "";
        location.reload();
    });
});

function abrirEdicao(id) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=leituraAgua&funcao=id&id=" + id,
        method: "GET",
        dataType: "json",
    })
    .done(function (leitura) {
        $("#editar-id").val(leitura.idLeituraAgua);
        $("#editar-residencia").val(leitura.idResidencia);
        $("#editar-data").val(leitura.data_leitura);
        $("#editar-leitura").val(leitura.leitura);
    })
    .fail(function () {
        alert("Leitura não encontrada.");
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
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=leituraAgua&funcao=editar&id=" + $("#editar-id").val(),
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
        alert("Não foi possível actualizar a leitura.");
    });
});

function removerLeitura(id) {
    if (!confirm("Tem a certeza que deseja remover esta leitura?")) return;

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=leituraAgua&funcao=apagar&id=" + id,
        method: "POST",
        dataType: "json",
    })
    .done(function (dados) {
        alert(dados.msg);
        location.reload();
    })
    .fail(function () {
        $("#resultado").text("Não foi possível remover a leitura.");
    });
}

$("#pesquisa").on("input", function () {
    let termoPesquisa = $(this).val().toLowerCase();

    $("#lista-leituras .item-leitura").each(function () {
        let conteudo = $(this).find(".residencia, .data, .valor, .custo").text().toLowerCase();

        if (conteudo.includes(termoPesquisa)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});
