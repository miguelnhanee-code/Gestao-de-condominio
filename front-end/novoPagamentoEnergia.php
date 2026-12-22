<?php

include_once(__DIR__ . "/../back-end/Controller/pagamentoEnergiaController.php");

if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

$id = '';
// if (isset($_SESSION['idUtilizador'])) {
//   $id = encontraResidenciaDoUtilizador($_SESSION['idUtilizador']);
// }

if (isset($_POST['gravar']) && !empty($id)) {
  if (!empty($_POST['data-pagamento']) && !empty($_POST['valor-pagamento'])) {


    $consumo = calcularConsumoKwh($_POST['valor-pagamento']);

    $pagamento = new PagamentoEnergia(null, $id, $_POST['data-pagamento'], $_POST['valor-pagamento'], $consumo);
    criacaoPagamentoEnergia($pagamento);
  }
  header('Location: residente-consumo-energia.php?id=' . $id);
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <link rel="stylesheet" href="css/novoPagamentoEnergia.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Novo pagamento | Kaya Hina</title>
  
</head>
<body class="modal-document">
  <main class="contentor">
    <div class="sobreposicao sobreposicao--embed" id="modal-novo-pagamento">
      <a class="sobreposicao__fechar" href="residente-consumo-energia.php?id=<?= $id ?>#fechar" target="_parent"></a>
      <form class="modal" action="novoPagamentoEnergia.php?id=<?= $id ?>" method="post" target="_parent">
        <a class="modal__fechar" href="residente-consumo-energia.php?id=<?= $id ?>#fechar" target="_parent">&times;</a>
        <h1 class="modal__titulo">Novo pagamento de energia </h1>
        <div class="modal__campo">
          <label for="data-pagamento">Data pagamento</label>
          <input class="campo" id="data-pagamento" name="data-pagamento" type="date">
        </div>
        <div class="modal__campo">
          <label for="valor-pagamento">Valor (MT)</label>
          <input class="campo" id="valor-pagamento" name="valor-pagamento" type="text" placeholder="Ex: 50.000,00">
        </div>
        <div class="modal__acoes">
          <button class="botao" type="submit" name="gravar">Guardar</button>
          <a class="botao botao--claro" href="residente-consumo-energia.php?id=<?= $id ?>#fechar" target="_parent">Cancelar</a>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
