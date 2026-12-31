function validarObrigatorio(valor, campo) {
    if (valor.trim() == "") {
        throw new Error(campo + " NÃO FOI PREENCHIDO");
    }
}

function validarTelefone(valor) {
    const metodo = $("#metodo-pagamento").val();
    const prefixo = valor.charAt(0) + valor.charAt(1);

    if (metodo == "mpesa" && prefixo != "84" && prefixo != "85") {
        throw new Error("M-PESA DEVE COMEÇAR COM 84 OU 85");
    }

    if (metodo == "emola" && prefixo != "86" && prefixo != "87") {
        throw new Error("E-MOLA DEVE COMEÇAR COM 86 OU 87");
    }
    if (metodo == "mkesh" && prefixo != "82" && prefixo != "83") {
        throw new Error("MKESH DEVE COMEÇAR COM 82 OU 83");
    }
}

function validarCampo(elemento) {
    $(elemento).next(".erro").remove();
    const valor = $(elemento).val() || "";
    const campo = elemento.name.toUpperCase();

    try {
        validarObrigatorio(valor, campo);

        if (elemento.id == "telefone") {
            validarTelefone(valor);
        }

        return true;
    } catch (erro) {
        $(elemento).after(`<span class="erro" style="color: red">${erro.message}</span>`);
        return false;
    }
}

$("#form-renda .campo").on("blur", function () {
    validarCampo(this);
});

$("#form-renda .campo").on("input change", function () {
    if ($(this).next(".erro").length) {
        validarCampo(this);
    }
});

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
    let valido = true;
    $(this).find(".campo").each(function () {
        if (!validarCampo(this)) {
            valido = false;
        }
    });
    if (!valido) return;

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
