let utilizadores = {};
let residencias = {};

$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=sessao",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        if (dados.id == 1) {
            $("#nome-tecnico").text(dados.nome);
        }
    });

$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=utilizador",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        dados.forEach(function (utilizador) {
            utilizadores[utilizador.idUtilizador] = utilizador;
        });

        listarResidencias();
    })
    .fail(function () {
        $("#resultado").text("Utilizadores não encontrados.");
    });

function listarResidencias() {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=residencia",
        method: "GET",
        dataType: "json",
    })
        .done(function (dados) {
            dados.forEach(function (residencia) {
                residencias[residencia.idResidencia] = residencia;
            });

            listarPedidos();
        })
        .fail(function () {
            $("#resultado").text("Residências não encontradas.");
        });
}

function listarPedidos() {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pedidoManutencao",
        method: "GET",
        dataType: "json",
    })
        .done(function (dados) {
            if (dados.length == 0) {
                $("#lista-pedidos").append(`<p>SEM NENHUM PEDIDO REGISTADO</p>`);
            }

            dados.forEach(function (pedido) {

                $("#lista-pedidos").append(`
                 <article class="mensagem-cartao">
                    <div class="mensagem-cartao__conteudo">
                        <strong>${pedido.categoria}</strong>
                        <span>Estado: ${pedido.estado}</span>
                        <span>${pedido.data_pedido}</span>
                        <label class="sr-only" for="estado-pedido-${pedido.idPedidoManutencao}">Estado do pedido</label>
                  
                      <select
    id="estado-pedido-${pedido.idPedidoManutencao}"
    class="campo"
    onchange="alterarEstado(${pedido.idPedidoManutencao}, this.value)">

    <option value="" selected disabled>Alterar estado</option>
    <option value="Aceite">Aceite</option>
    <option value="Concluído">Concluído</option>
    <option value="Rejeitado">Rejeitado</option>

</select>
                    </div>
                    <div class="mensagem-cartao__conteudo">
                        <strong> NOme Residência: Residência ${pedido.idResidencia}</strong>
                        <span>Solicitante: ${utilizadores[pedido.idUtilizador].nome}</span>
                        <span>Contacto: ${utilizadores[pedido.idUtilizador].telefone}</span>
                    </div>
                    <div class="mensagem-cartao__conteudo">
                        <strong>Descrição do problema</strong>
                        <span>${pedido.descricao}</span>
                    </div>
                </article> `);

                $(`#estado-pedido-${pedido.idPedidoManutencao}`).val(pedido.estado);
            });
        })
        .fail(function () {
            $("#resultado").text("Pedidos não encontrados.");
        });
}

function alterarEstado(id, estado) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pedidoManutencao&funcao=id&id=" + id,
        method: "GET",
        dataType: "json",
    })
        .done(function (pedido) {
            pedido.estado = estado;

            $.ajax({
                url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pedidoManutencao&funcao=editar&id=" + id,
                method: "POST",
                data: pedido,
                dataType: "json",
            })
                .done(function (dados) {
                    alert(dados.msg);
                    location.reload();
                })
                .fail(function () {
                    alert("Não foi possível actualizar o pedido.");
                });
        })
        .fail(function () {
            alert("Pedido não encontrado.");
        });
}

$("#pesquisa").on("input", function () {
    let termoPesquisa = $(this).val().toLowerCase();

    $("#lista-pedidos .mensagem-cartao").each(function () {
        let conteudo = $(this).find("strong, span").text().toLowerCase();

        if (conteudo.includes(termoPesquisa)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});