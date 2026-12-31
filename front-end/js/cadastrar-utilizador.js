function validarObrigatorio(valor, campo) {
    if (valor.trim() == "") {
        throw new Error(campo + " NAO FOI PREENCHIDO");
    }
}

function validarNome(valor, campo) {
    validarObrigatorio(valor, campo);
    const texto = valor.trim();

    if (!/^[A-Za-zÀ-ÖØ-öø-ÿ ]+$/.test(texto)) {
        throw new Error(campo + " DEVE CONTER APENAS LETRAS");
    }
    if (texto.replace(/ /g, "").length < 2) {
        throw new Error(campo + " DEVE TER NO MINIMO 2 LETRAS");
    }
}

function validarContacto(valor, campo) {
    validarObrigatorio(valor, campo);
    const texto = valor.trim();

    if (!/^[0-9]+$/.test(texto)) {
        throw new Error(campo + " DEVE CONTER APENAS NUMEROS");
    }   
    if (texto.length > 9) {
        throw new Error(campo + " DEVE TER NO MAXIMO 9 NUMEROS");
    }
}

function validarBI(valor, campo) {
    validarObrigatorio(valor, campo);

    if (!/^[0-9]{12}[A-Z]$/.test(valor.trim())) {
        throw new Error(campo + " DEVE TER 12 NUMEROS E 1 LETRA MAIUSCULA NO FIM");
    }
}

function validarCampo(elemento) {
    const valor = $(elemento).val() || "";
    const campo = $("label[for='" + elemento.id + "']").text().toUpperCase();

    $(elemento).next(".erro").remove();

    try {
        if (elemento.id == "nome") {
            validarNome(valor, campo);
        } else if (elemento.id == "telefone") {
            validarContacto(valor, campo);
        } else if (elemento.id == "nr-bi") {
            validarBI(valor, campo);
        } else {
            validarObrigatorio(valor, campo);
        }

        if (elemento.validity.typeMismatch) {
            throw new Error(campo + " INVALIDO");
        }
        return true;
    } catch (erro) {
        $(elemento).after(`<span class="erro" style="color: red">${erro.message}</span>`);
        return false;
    }
}

// desactiva os avisos do navegador para aparecerem as mensagens do sistema
$("form").attr("novalidate", "novalidate");

$("form .campo").on("blur", function () {
    validarCampo(this);
});

$("form .campo").on("input change", function () {
    if ($(this).next(".erro").length > 0) {
        validarCampo(this);
    }
});

$("form").on("submit", function (evento) {
    evento.preventDefault();
    const formulario = this;
    let valido = true;

    $("#resultado").text("");

    $(formulario).find(".campo").each(function () {
        if (!validarCampo(this)) {
            valido = false;
        }
    });

    if (!valido) return;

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