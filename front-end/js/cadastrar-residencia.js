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
