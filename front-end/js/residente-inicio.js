$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=sessao",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        if (dados.id != 1) {
            $("#lista-mensagens-residente").append(`<p>Inicie sessão para consultar o seu painel.</p>`);
            return;
        }

        $("#titulo-boas-vindas").text(`Olá, ${dados.nome}!`);

        listarMensagens();
        listarDependentes(dados.idUtilizador);
        contarPedidos(dados.idUtilizador);
        listarArrendamentos(dados.idUtilizador);
    })
    .fail(function () {
        $("#lista-mensagens-residente").append(`<p>Não foi possível verificar a sessão.</p>`);
    });

function listarMensagens() {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=mensagem",
        method: "GET",
        dataType: "json",
    })
        .done(function (dados) {
            $("#mensagens-recebidas").text(dados.length);

            if (dados.length == 0) {
                $("#lista-mensagens-residente").append(`<p>SEM NENHUMA MENSAGEM REGISTADA</p>`);
            }

            dados.sort(function (a, b) {
                return b.idMensagem - a.idMensagem;
            });

            dados.slice(0, 3).forEach(function (mensagem) {

                $("#lista-mensagens-residente").append(`
                    <article class="mensagem-cartao">
                        <div class="mensagem-cartao__avatar" aria-hidden="true">A</div>
                        <div class="mensagem-cartao__conteudo">
                            <strong>Administracao</strong>
                            <span>Tipo: ${mensagem.tipo} · ${ mensagem.data_envio}</span>
                        </div>
                        <a class="botao botao--pequeno" href="mensagens.html">Ver Mensagem</a>
                    </article>`);
            });
        })
        .fail(function () {
            $("#lista-mensagens-residente").append(`<p>Mensagens não encontradas.</p>`);
        });
}

function listarDependentes(idUtilizador) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=dependente",
        method: "GET",
        dataType: "json",
    })
        .done(function (dados) {
            const meus = dados.filter(function (dependente) {
                return dependente.idUtilizador == idUtilizador;
            });

            $("#total-dependentes").text(meus.length);

            if (meus.length == 0) {
                $("#lista-dependentes-residente").append(`<p>SEM NENHUM DEPENDENTE REGISTADO</p>`);
            }

            meus.forEach(function (dependente) {
                $("#lista-dependentes-residente").append(`
                    <article class="venda">
                        <div class="venda__miniatura venda__miniatura--azul"><i class="ph ph-user" aria-hidden="true"></i></div>
                        <div class="venda__dados">
                            <strong>${dependente.nome}</strong>
                            <span>${dependente.parentesco}</span>
                        </div>
                    </article>`);
            });
        })
        .fail(function () {
            $("#lista-dependentes-residente").append(`<p>Dependentes não encontrados.</p>`);
        });
}

function contarPedidos(idUtilizador) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=pedidoManutencao",
        method: "GET",
        dataType: "json",
    })
        .done(function (pedidos) {
            const meus = pedidos.filter(function (pedido) {
                return pedido.idUtilizador == idUtilizador;
            });

            $("#pedidos-manutencao").text(meus.length);
        });
}

function listarArrendamentos(idUtilizador) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=arrendamento",
        method: "GET",
        dataType: "json",
    })
        .done(function (arrendamentos) {
            const meus = arrendamentos.filter(function (arrendamento) {
                return arrendamento.idUtilizador == idUtilizador;
            });

            const activo = meus.find(function (arrendamento) {
                return arrendamento.estado == "Ativo";
            });

            if (activo) {
                mostrarResidencia(activo.idResidencia);
            }

            contarPagamentosPendentes(meus.map(function (arrendamento) {
                return arrendamento.idArrendamento;
            }));
        });
}

function mostrarResidencia(idResidencia) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=residencia&funcao=id&id=" + idResidencia,
        method: "GET",
        dataType: "json",
    })
        .done(function (residencia) {
            $("#residencia-activa").text(`Residência activa: ${residencia.tipologia} · #${residencia.idResidencia}`);
        });
}

function contarPagamentosPendentes(meus) {
    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=factura",
        method: "GET",
        dataType: "json",
    })
        .done(function (facturas) {
            const pendentes = facturas.filter(function (factura) {
                return meus.includes(factura.idArrendamento) && factura.estado == "Pendente";
            });

            $("#pagamentos-pendentes").text(pendentes.length);
        });
}