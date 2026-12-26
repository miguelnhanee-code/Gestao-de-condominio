$(function () {
  $("[data-upload]").each(function () {
    const area = $(this);
    const input = area.find('input[type="file"]');
    const label = area.find("[data-upload-label]");
    const nomeOriginal = label.text();

    input.on("change", function () {
      label.text(this.files.length > 0 ? this.files[0].name : nomeOriginal);
    });
  });
});


$("[data-upload] input").on("change", function () {
  const nome = this.files.length > 0 ? this.files[0].name : "Adicionar imagem";
  $(this).siblings("[data-upload-label]").text(nome);
});

$("form").on("submit", function (evento) {
  evento.preventDefault();
  const formulario = this;

  $.ajax({
    url: "http://localhost/Gestao-de-condominio/back-end/api/index.php?object=residencia&funcao=gravar",
    method: "POST",
    data: new FormData(formulario),
    processData: false,
    contentType: false,
    dataType: "json",
  })
    .done(function (dados) {
      $("#resultado").text(dados.msg);

      if (dados.id == 1) {
        formulario.reset();
        $("[data-upload] input").trigger("change");
      }
    })

    .fail(function () {
      $("#resultado").text("Não foi possível registar a residência.");
    });

});
