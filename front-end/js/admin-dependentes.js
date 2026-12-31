
let nomesClientes = {};

$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=utilizador",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        dados.forEach(function (utilizador) {
            nomesClientes[utilizador.idUtilizador] = utilizador.nome;

            if (utilizador.perfil == "Residente") {
                $(".select-cliente").append(`<option value="${utilizador.idUtilizador}">${utilizador.nome}</option>`);
            }
        });

        listarDependentes();
    })
    .fail(function () {
        $("#resultado").text("Utilizadores não encontrados.");
    });

function listarDependentes() {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=dependente",
        method: "GET",
        dataType: "json",
    })
        .done(function (dados) {
            $("#lista-dependentes").empty();

            if (dados.length == 0) {
                $("#lista-dependentes").append(`<tr><td colspan="6">SEM NENHUM DEPENDENTE REGISTADO</td></tr>`);
            }

            dados.forEach(function (dependente) {
                $("#lista-dependentes").append(`
                 <tr class="item-dependente">
                    <td>${dependente.idDependente}</td>
                    <td class="cliente">${nomesClientes[dependente.idUtilizador]}</td>
                    <td class="nome">${dependente.nome}</td>
                    <td class="parentesco">${dependente.parentesco}</td>
                    <td class="bi">${dependente.numero_bi}</td>
                    <td>
                        <div class="acoes">
                            <a href="#modal-editar-dependente" onclick="abrirEdicao(${dependente.idDependente})" class="acao" aria-label="Editar dependente"><i class="ph ph-pencil-simple"></i></a>
                            <button type="button" onclick="removerDependente(${dependente.idDependente})" class="acao acao--remover" aria-label="Remover dependente"><i class="ph ph-trash"></i></button>
                        </div>
                    </td>
                </tr> `);
            });
        })
        .fail(function () {
            $("#resultado").text("Dependentes não encontrados.");
        });
}

// VALIDAÇÕES

function validarObrigatorio(valor, campo) {
    if (valor.trim() == "") {
        throw new Error(campo + " NÃO FOI PREENCHIDO");
    }
}

function validarNome(valor, campo) {
    validarObrigatorio(valor, campo);

    const texto = valor.trim();

    if (!/^[A-Za-zÀ-ÖØ-öø-ÿ ]+$/.test(texto)) {
        throw new Error(campo + " DEVE CONTER APENAS LETRAS");
    }

    if (texto.replace(/ /g, "").length < 2) {
        throw new Error(campo + " DEVE TER NO MÍNIMO 2 LETRAS");
    }
}

function validarBI(valor, campo) {
    validarObrigatorio(valor, campo);

    if (!/^[0-9]{12}[A-Z]$/.test(valor.trim())) {
        throw new Error(campo + " DEVE TER 12 NÚMEROS E 1 LETRA MAIÚSCULA NO FIM");
    }
}

function validarCampo(elemento) {
    const valor = $(elemento).val() || "";
    let campo = elemento.placeholder || elemento.name;

    if (elemento.name == "idUtilizador") {
        campo = "CLIENTE";
    }

    if (elemento.name == "parentesco") {
        campo = "PARENTESCO";
    }

    campo = campo.toUpperCase();

    $(elemento).next(".erro").remove();

    try {
        validarObrigatorio(valor, campo);

        if (elemento.name == "nome") {
            validarNome(valor, campo);
        } else if (elemento.name == "numero_bi") {
            validarBI(valor, campo);
        }

        return true;

    } catch (erro) {
        $(elemento).after(`<span class="erro" style="color: red">${erro.message}</span>`);
        return false;
    }
}

// DESACTIVAR AVISOS PADRÃO DO NAVEGADOR

$("#form-novo, #form-editar").attr("novalidate", "novalidate");

// VALIDAR AO SAIR DO CAMPO

$("#form-novo .campo, #form-editar .campo").on("blur", function () {
    validarCampo(this);
});

// VALIDAR NOVAMENTE QUANDO O UTILIZADOR CORRIGIR O CAMPO

$("#form-novo .campo, #form-editar .campo").on("input change", function () {
    if ($(this).next(".erro").length > 0) {
        validarCampo(this);
    }
});

// REGISTAR DEPENDENTE

$("#form-novo").on("submit", function (evento) {
    evento.preventDefault();

    let valido = true;

    $(this).find(".campo").each(function () {
        if (!validarCampo(this)) {
            valido = false;
        }
    });

    if (!valido) return;

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=dependente&funcao=gravar",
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
            alert("Não foi possível registar o dependente.");
        });
});

// CARREGAR DADOS PARA EDIÇÃO

function abrirEdicao(id) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=dependente&funcao=id&id=" + id,
        method: "GET",
        dataType: "json",
    })
        .done(function (dependente) {
            $("#editar-id").val(dependente.idDependente);
            $("#editar-nome").val(dependente.nome);
            $("#editar-parentesco").val(dependente.parentesco);
            $("#editar-bi").val(dependente.numero_bi);
            $("#editar-cliente").val(dependente.idUtilizador);
        })
        .fail(function () {
            alert("Dependente não encontrado.");
        });
}

// EDITAR DEPENDENTE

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
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=dependente&funcao=editar&id=" + $("#editar-id").val(),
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
            alert("Não foi possível actualizar o dependente.");
        });
});

// REMOVER DEPENDENTE

function removerDependente(id) {
    if (!confirm("Tem a certeza que deseja remover este dependente?")) return;

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=dependente&funcao=apagar&id=" + id,
        method: "POST",
        dataType: "json",
    })
        .done(function (dados) {
            alert(dados.msg);
            location.reload();
        })
        .fail(function () {
            $("#resultado").text("Não foi possível remover o dependente.");
        });
}

// PESQUISAR DEPENDENTES

$("#pesquisa").on("input", function () {
    let termoPesquisa = $(this).val().toLowerCase();

    $("#lista-dependentes .item-dependente").each(function () {
        let conteudo = $(this).find(".cliente, .nome, .parentesco").text().toLowerCase();

        if (conteudo.includes(termoPesquisa)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});
