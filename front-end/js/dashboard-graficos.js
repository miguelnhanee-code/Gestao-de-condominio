$(function () {
  $('.grafico[data-meses]').each(function () {
    var $grafico = $(this);
    var meses = JSON.parse($grafico.attr('data-meses') || '[]');
    var $eixo = $grafico.find('.eixo-y');
    var $area = $grafico.find('.grafico__area');

    if (!meses.length) {
      $area.text($grafico.attr('data-mensagem-vazia') || 'Dados do gráfico indisponíveis.');
      return;
    }

    var maiorValor = meses.reduce(function (maior, mes) {
      return Math.max(maior, Number(mes.total) || 0);
    }, 0);
    var limite = Math.max(4, Math.ceil(maiorValor / 4) * 4);

    for (var tick = 4; tick >= 0; tick--) {
      var valorEixo = Number((limite * tick / 4).toFixed(1));
      $('<span>').text(String(valorEixo).replace('.', ',')).appendTo($eixo);
    }

    meses.forEach(function (mes, indice) {
      var valor = Number(mes.total) || 0;
      var altura = valor ? valor / limite * 100 : 0;
      var rotulo = String(Number(valor.toFixed(1))).replace('.', ',');
      var $barra = $('<div>')
        .addClass(indice === meses.length - 1 ? 'barra barra--ativa' : 'barra')
        .css('--altura', altura + '%')
        .append($('<span>').text(rotulo));
      var $grupo = $('<div>')
        .addClass('barra-grupo')
        .append($barra)
        .append($('<small>').text(mes.mes));

      $area.append($grupo);
    });
  });
});
