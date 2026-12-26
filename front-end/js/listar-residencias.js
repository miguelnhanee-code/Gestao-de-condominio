$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=residencia",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        dados.forEach(function (residencia) {
            $("#lista-residencias").append(`
             <tr class="item-residencia">
                <td><strong><small>Residencia ${residencia.idResidencia}</small></strong></td>
                <td><img class="residencia-foto" src="${residencia.foto}"></td>
                <td class="tipologia"><strong>${residencia.tipologia}</strong></td>
                <td class="descricao">${residencia.descricao}</td>
                <td class="valorMensal">${residencia.valorMensal} MT</td>
                <td class="contador">${residencia.contadorAgua}</td>
                <td><span class="estado">${residencia.estado}</span></td>
                <td>
                    <div class="acoes">
                        <a href="#modal-editar-residencia" onclick="document.querySelector('.modal-iframe').src = 'editarResidencia.html?id=${residencia.idResidencia}#modal-editar-residencia';" class="acao" aria-label="Editar residência"><i class="ph ph-pencil-simple"></i></a>
                        <button type="button" onclick="removerResidencia(${residencia.idResidencia})" class="acao acao--remover" aria-label="Remover residência"><i class="ph ph-trash"></i></button>
                    </div>
                </td>
            </tr> `);
        });
    })
    .fail(function () {
        $("#resultado").text("Residências não encontradas.");
    });

function removerResidencia(id) {
    if (!confirm("Tem a certeza que deseja remover esta residência?")) return;

    $.ajax({
        url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=residencia&funcao=apagar&id=" + id,
        method: "POST",
        dataType: "json",
    })
        .done(function (dados) {
            alert(dados.msg);
            location.reload();
        })
        .fail(function () {
            $("#resultado").text("Não foi possível remover a residência.");
        });
}

$(".campo--pesquisa").on("input", function () {
    let termoPesquisa = $(this).val().toLowerCase();
    $("#lista-residencias .item-residencia").each(function () {
        let conteudo = $(this).find(".tipologia, .descricao, .valorMensal").text().toLowerCase();
        if (conteudo.includes(termoPesquisa)) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
});