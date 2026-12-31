function validarObrigatorio(valor, campo) {
    if (valor.trim() == "") {
        throw new Error(campo + " NÃO FOI PREENCHIDO");
    }
}

function validarCampo(elemento) {
    $(elemento).next(".erro").remove();

    const valor = $(elemento).val() || "";
    const campo = elemento.name.toUpperCase();

    try {
        validarObrigatorio(valor, campo);
        return true;
    } catch (erro) {
        $(elemento).after(`<span class="erro" style="color: red">${erro.message}</span>`);
        return false;
    }
}

$("#form-pedido .campo").on("blur", function () {
    validarCampo(this);
});

$("#form-pedido .campo").on("input change", function () {
    if ($(this).next(".erro").length) {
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
            $("#resultado").text("Inicie sessão para consultar os seus pedidos.");
            return;
        }

        $("#idUtilizador").val(dados.idUtilizador);

        $.ajax({
            url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pedidoManutencao",
            method: "GET",
            dataType: "json",
        }).done(function (pedidos) {
            const meus = pedidos.filter(function (pedido) {
                return pedido.idUtilizador == dados.idUtilizador;
            });

            if (meus.length == 0) {
                $("#lista-pedidos").append(`<tr><td colspan="5">SEM NENHUM PEDIDO REGISTADO</td></tr>`);
            }

            meus.forEach(function (pedido) {
                const data = pedido.data_pedido.split("-").reverse().join("/");

                $("#lista-pedidos").append(`
                    <tr>
                        <td>${pedido.idPedidoManutencao}</td>
                        <td>${pedido.descricao}</td>
                        <td>${data}</td>
                        <td>${pedido.categoria}</td>
                        <td>${pedido.estado}</td>
                    </tr>
                `);
            });
        }).fail(function () {
            $("#resultado").text("Pedidos não encontrados.");
        });
    })
    .fail(function () {
        $("#resultado").text("Não foi possível verificar a sessão.");
    });

$("#form-pedido").on("submit", function (evento) {
    evento.preventDefault();

    let valido = true;

    $(this).find(".campo").each(function () {
        if (!validarCampo(this)) {
            valido = false;
        }
    });

    if (!valido) return;

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pedidoManutencao&funcao=gravar",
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
            alert("Não foi possível enviar o pedido.");
        });
});
