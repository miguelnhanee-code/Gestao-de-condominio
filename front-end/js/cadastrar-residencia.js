
function validarObrigatorio(valor, campo) {
    if (valor.trim() == "") {
        throw new Error(campo + " NÃO FOI PREENCHIDO");
    }
}

function validarDescricao(valor, campo) {
    validarObrigatorio(valor, campo);

    if (valor.trim().replace(/ /g, "").length < 100) {
        throw new Error(campo + " DEVE TER NO MÍNIMO 100 LETRAS");
    }
}

function validarNumeroInteiro(valor, campo) {
    validarObrigatorio(valor, campo);

    if (!/^[0-9]+$/.test(valor.trim())) {
        throw new Error(campo + " DEVE CONTER APENAS NÚMEROS INTEIROS");
    }
}

function validarContador(valor, campo) {
    validarNumeroInteiro(valor, campo);

    if (valor.trim().length != 9) {
        throw new Error(campo + " DEVE TER EXATAMENTE 9 NÚMEROS");
    }
}

function validarCampo(elemento) {
    const valor = $(elemento).val() || "";
    const campo = $("label[for='" + elemento.id + "']").text().toUpperCase();

    $(elemento).next(".erro").remove();

    try {
        if (elemento.id == "descricao") {
            validarDescricao(valor, campo);
        } else if (elemento.id == "valorMensal") {
            validarNumeroInteiro(valor, campo);
        } else if (elemento.id == "contadorAgua") {
            validarContador(valor, campo);
        } else {
            validarObrigatorio(valor, campo);
        }

        return true;
    } catch (erro) {
        $(elemento).after(`<span class="erro" style="color: red">${erro.message}</span>`);
        return false;
    }
}

function validarImagem(elemento) {
    $(elemento).next(".erro").remove();

    if (elemento.files.length == 0) {
        $(elemento).after(`<span class="erro" style="color: red">IMAGEM NÃO FOI SELECIONADA</span>`);
        return false;
    }

    return true;
}

$(function () {
    $("[data-upload]").each(function () {
        const area = $(this);
        const input = area.find('input[type="file"]');
        const label = area.find("[data-upload-label]");
        const nomeOriginal = label.text();

        input.on("change", function () {
            label.text(this.files.length > 0 ? this.files[0].name : nomeOriginal);
        });
    });
});

$("form").attr("novalidate", "novalidate");

$("form .campo").on("blur", function () {
    if (this.type == "file") {
        validarImagem(this);
    } else {
        validarCampo(this);
    }
});

$("form .campo").on("input change", function () {
    if ($(this).next(".erro").length > 0) {
        if (this.type == "file") {
            validarImagem(this);
        } else {
            validarCampo(this);
        }
    }
});

$("form").on("submit", function (evento) {
    evento.preventDefault();

    const formulario = this;
    let valido = true;

    $(formulario).find(".campo").each(function () {
        if (this.type == "file") {
            if (!validarImagem(this)) {
                valido = false;
            }
        } else {
            if (!validarCampo(this)) {
                valido = false;
            }
        }
    });

    if (!valido) return;

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=residencia&funcao=gravar",
        method: "POST",
        data: new FormData(formulario),
        processData: false,
        contentType: false,
        dataType: "json",
    })
        .done(function (dados) {
            $("#resultado").text(dados.msg);

            if (dados.id == 1) {
                formulario.reset();
                $("[data-upload] input").trigger("change");
            }
        })
        .fail(function () {
            $("#resultado").text("Não foi possível registar a residência.");
        });
});
