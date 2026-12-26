$.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=residencia",
    method: "GET",
    dataType: "json",
})
    .done(function (dados) {
        dados.forEach(function (residencia) {
            const foto = residencia.foto || "assets/img/casa-capa.jpg";

            $("#lista-residencias").append(`
             <article class="card">
                <img class="card__image" src="${foto}" alt="Residência">
                <div class="card__info">
                  <p class="card__price">${residencia.valorMensal} MZN</p>
                    <p class="card__price">${residencia.tipologia} </p>

                  <ul class="card__features">
                    <li><i class="ph-light ph-info" aria-hidden="true"></i><span>${residencia.estado}</span></li>
                  </ul>
                  <a class="card__button" href="casa.html?id=${residencia.idResidencia}">Ver detalhes</a>
                </div>
              </article> `);
        });
    })
    .fail(function () {
        $("#resultado").text("Residências não encontradas.");
    });