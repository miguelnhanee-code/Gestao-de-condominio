const id = new URLSearchParams(window.location.search).get("id");

$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=residencia&funcao=id&id=" + id,
    method: "GET",
    dataType: "json",
})
    .done(function (residencia) {
        $(".casa__nome").text(residencia.tipologia);
        $(".casa__preco").text(residencia.valorMensal + " MZN");
        $(".casa__principal").attr("src", residencia.foto || "assets/img/casa-capa.jpg");
        $("#preco").text(residencia.valorMensal + " MZN");
        $("#estado").text(residencia.estado);
        $("#tipologia").text(residencia.tipologia);
        $("#descricao").text(residencia.descricao);
        $(".casa__arrendar").attr("href", "login.html?arrendar=" + residencia.idResidencia);
    })
    .fail(function () {
        $("#resultado").text("Residência não encontrada.");
    });

$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=residencia&funcao=imagens&id=" + id,
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        dados.forEach(function (imagem) {
            $(".galeria__fotos").append(`<img src="${imagem}" alt="Foto da residência">`);
        });
    })
    .fail(function () {
        $("#resultado").text("Não foi possível carregar a galeria.");
    });