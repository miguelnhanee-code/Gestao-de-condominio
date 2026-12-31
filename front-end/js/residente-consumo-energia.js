function validarObrigatorio(valor, campo) {
    if (valor.trim() == "") {
        throw new Error(campo + " NÃO FOI PREENCHIDO");
    }
}

function validarInteiro(valor, campo) {
    validarObrigatorio(valor, campo);

    if (!/^[0-9]+$/.test(valor.trim())) {
        throw new Error(campo + " DEVE CONTER APENAS NÚMEROS INTEIROS");
    }
}

function validarData(valor, campo) {
    validarObrigatorio(valor, campo);

    if (valor > new Date().toISOString().split("T")[0]) {
        throw new Error(campo + " DATA INVÁLIDA");
    }
}

function validarCampo(elemento) {
    const valor = $(elemento).val() || "";
    const campo = $("label[for='" + elemento.id + "']").text().trim().toUpperCase();

    $(elemento).next(".erro").remove();

    try {
        if (elemento.name == "data_pagamento") {
            validarData(valor, campo);
        } else if (elemento.name == "valor") {
            validarInteiro(valor, campo);
        } else {
            validarObrigatorio(valor, campo);
        }

        return true;
    } catch (erro) {
        $(elemento).after(`< span class="erro" style = "color: red" > ${erro.message}</span > `);
        return false;
    }
}

$("#form-pagamento, #form-editar").attr("novalidate", "novalidate");

$("#form-pagamento .campo, #form-editar .campo").on("blur", function () {
    validarCampo(this);
});

$("#form-pagamento .campo, #form-editar .campo").on("input change", function () {
    if ($(this).next(".erro").length > 0) {
        validarCampo(this);
    }
});

$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=sessao",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        if (dados.id != 1) {
            $("#resultado").text("Inicie sessão para consultar o consumo de energia.");
            return;
        }

        let idResidencia = 0;

        $.ajax({
            url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=arrendamento",
            method: "GET",
            dataType: "json",
        })
            .done(function (arrendamentos) {
                arrendamentos.forEach(function (arrendamento) {
                    if (arrendamento.idUtilizador == dados.idUtilizador && arrendamento.estado == "Ativo") {
                        idResidencia = arrendamento.idResidencia;
                    }
                });

                if (!idResidencia) {
                    $("#resultado").text("Não tem nenhum arrendamento activo.");
                    return;
                }

                $("#idResidencia").val(idResidencia);

                listarPagamentos(idResidencia);
            })
            .fail(function () {
                $("#resultado").text("Arrendamento não encontrado.");
            });
    })
    .fail(function () {
        $("#resultado").text("Não foi possível verificar a sessão.");
    });

function listarPagamentos(idResidencia) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pagamentoEnergia",
        method: "GET",
        dataType: "json",
    })
        .done(function (dados) {
            const meus = dados.filter(function (pagamento) {
                return pagamento.idResidencia == idResidencia;
            });

            $("#lista-pagamentos").empty();

            if (meus.length == 0) {
                $("#lista-pagamentos").append(`<tr><td colspan="5">SEM NENHUM PAGAMENTO DE ENERGIA REGISTADO</td></tr>`);
                return;
            }

            meus.sort(function (a, b) {
                return b.dataPagamento.localeCompare(a.dataPagamento);
            });

            meus.forEach(function (pagamento) {
                const data = pagamento.dataPagamento.split("-").reverse().join("/");

                $("#lista-pagamentos").append(`
                    <tr class="item-pagamento">
                        <td>${pagamento.idPagamentoEnergia}</td>
                        <td class="data">${data}</td>
                        <td class="valor">${pagamento.valor} MZN</td>
                        <td class="consumo">${pagamento.consumo}</td>
                        <td>
                            <div class="acoes">
                                <a href="#modal-editar-pagamento" onclick="abrirEdicao(${pagamento.idPagamentoEnergia})" class="acao" aria-label="Editar pagamento">
                                    <i class="ph ph-pencil-simple"></i>
                                </a>
                                <button type="button" onclick="removerPagamento(${pagamento.idPagamentoEnergia})" class="acao acao--remover" aria-label="Remover pagamento">
                                    <i class="ph ph-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `);
            });

            const valores = meus.map(function (pagamento) {
                return Number(pagamento.valor);
            });

            $("#ultimo").text(valores[0]);
            $("#menor").text(Math.min(...valores));
            $("#maior").text(Math.max(...valores));
        })
        .fail(function () {
            $("#resultado").text("Pagamentos não encontrados.");
        });
}

$("#form-pagamento").on("submit", function (evento) {
    evento.preventDefault();

    let valido = true;

    $(this).find(".campo").each(function () {
        if (!validarCampo(this)) {
            valido = false;
        }
    });

    if (!valido) return;

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pagamentoEnergia&funcao=gravar",
        method: "POST",
        data: $(this).serialize(),
        dataType: "json",
    })
        .done(function (dados) {
            alert(dados.msg);
            location.hash = "";
            location.reload();
        })
        .fail(function (erro) {
            console.log("Estado:", erro.status);
            console.log("Resposta:", erro.responseText);
            alert("Não foi possível registar o pagamento.");
        });
});

function abrirEdicao(id) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pagamentoEnergia&funcao=id&id=" + id,
        method: "GET",
        dataType: "json",
    })
        .done(function (pagamento) {
            $("#editar-id").val(pagamento.idPagamentoEnergia);
            $("#editar-data").val(pagamento.dataPagamento);
            $("#editar-valor").val(Number(pagamento.valor));
        })
        .fail(function () {
            alert("Pagamento não encontrado.");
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
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pagamentoEnergia&funcao=editar&id=" + $("#editar-id").val(),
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
            alert("Não foi possível actualizar o pagamento.");
        });
});

function removerPagamento(id) {
    if (!confirm("Tem a certeza que deseja remover este pagamento?")) return;

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pagamentoEnergia&funcao=apagar&id=" + id,
        method: "POST",
        dataType: "json",
    })
        .done(function (dados) {
            alert(dados.msg);
            location.reload();
        })
        .fail(function () {
            $("#resultado").text("Não foi possível remover o pagamento.");
        });
}

$("#pesquisa").on("input", function () {
    let termoPesquisa = $(this).val().toLowerCase();

    $("#lista-pagamentos .item-pagamento").each(function () {
        let conteudo = $(this).find(".data, .valor, .consumo").text().toLowerCase();

        if (conteudo.includes(termoPesquisa)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});