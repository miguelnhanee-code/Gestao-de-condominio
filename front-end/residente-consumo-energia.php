<?php

session_start();

include_once(__DIR__ . "/../back-end/Controller/arrendamentoController.php");
include_once(__DIR__ . "/../back-end/Controller/pagamentoEnergiaController.php");

// 1. Descobrir a residência pelo arrendamento ativo
if (empty($_SESSION['idResidencia']) && isset($_SESSION['idUtilizador'])) {
  $arr = encontraArrendamentoAtivo($_SESSION['idUtilizador']);
  if ($arr) {
    $_SESSION['idResidencia'] = (int)$arr->getIdResidencia();
  }
}

// 2. Gravar só quando o formulário for enviado
$erro = '';
if (isset($_POST['gravar'])) {
  if (empty($_POST['dataPagamento']) || empty($_POST['valor'])) {
    $erro = "Preencha a data e o valor.";
  } elseif (empty($_SESSION['idResidencia'])) {
    $erro = "Não tem nenhum arrendamento ativo associado à sua conta.";
  } elseif (!is_numeric($_POST['valor'])) {
    $erro = "Valor inválido.";
  } else {
    $novoPagamento = new PagamentoEnergia(
      null,
      (int)$_SESSION['idResidencia'],
      $_POST['dataPagamento'],
      $_POST['valor'],
      calcularConsumoKwh($_POST['valor'])
    );
    criacaoPagamentoEnergia($novoPagamento);
    header('Location: residente-consumo-energia.php');
    exit;
  }
}

$pagamentos = array();
if (!empty($_SESSION['idResidencia'])) {
  $pagamentos = listarPagamentosEnergia($_SESSION['idResidencia']);
}

$ultimo = 0;
$menor = 0;
$maior = 0;
if (count($pagamentos) > 0) {
  $ultimo = $pagamentos[0]->getValor();
  $menor = $pagamentos[0]->getValor();
  $maior = $pagamentos[0]->getValor();
  foreach ($pagamentos as $p) {
    if ($p->getValor() < $menor) {
      $menor = $p->getValor();
    }
    if ($p->getValor() > $maior) {
      $maior = $p->getValor();
    }
  }
}

?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/residente-consumo-energia.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Consumo de energia | Kaya Hina</title>

  <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body>
  <header class="cabecalho">
    <div class="contentor">
      <div class="cabecalho__linha">
        <nav class="menu"><a class="cabecalho__logo" href="#"><img src="assets/img/logo.png" alt="Kaya Hina"></a><a href="residente-inicio.php">Início</a><a href="residente-pagamentos.php">Pagamentos</a><a href="pedido-de-manutencao.php">Solicitar manutenção</a><a href="mensagens.php">Mensagens</a><a href="residente-consumo-energia.php" class="ativo">Consumo de energia</a><a href="logout.php">Sair</a></nav>
        <div class="utilizador"><strong><?= isset($_SESSION['nome']) ? $_SESSION['nome'] : ''; ?></strong>Residente</div>
      </div>
    </div>
  </header>
  <main class="contentor">
    <h1 class="titulo-pagina">Consumo de energia</h1>
    <div class="resumo">
      <div class="resumo__item"><i class="ph ph-money"></i><span>Ultimo pagamento<br><?= $ultimo ?> MZN</span></div>
      <div class="resumo__item resumo__item--menor"><i class="ph ph-trend-up"></i><span><b>Menor gasto</b><?= $menor ?> MZN</span></div>
      <div class="resumo__item resumo__item--maior"><i class="ph ph-trend-down"></i><span><b>Maior gasto</b><?= $maior ?> MZN</span></div>
      <a class="botao" href="#modal-novo-pagamento">+ Adicionar novo pagamento</a>
    </div>
    <div class="tabela-caixa">
      <table class="tabela ">
        <thead>
          <tr>
            <th>ID</th>
            <th>Data pagamento</th>
            <th>Valor</th>
            <th>Consumo (kWh)</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($pagamentos) == 0) { ?>
            <tr>
              <td colspan="4">SEM NENHUM PAGAMENTO DE ENERGIA REGISTADO</td>
            </tr>
          <?php } else { ?>
            <?php foreach ($pagamentos as $pagamento) { ?>
              <tr>
                <td><?= $pagamento->getIdPagamentoEnergia() ?></td>
                <td><?= date('d/m/Y', strtotime($pagamento->getDataPagamento())) ?></td>
                <td><?= $pagamento->getValor() ?></td>
                <td><?= $pagamento->getConsumo() ?></td>
              </tr>
          <?php }
          } ?>
        </tbody>
      </table>
    </div>
    <div class="acoes-fim"><a class="botao botao--pequeno" href="#">Menor gasto</a><a class="botao botao--pequeno" href="#">Maior gasto</a></div>
  </main>

  <!-- MODAL NOVO PAGAMENTO-->
  <div class="sobreposicao" id="modal-novo-pagamento">
    <a class="sobreposicao__fechar" href="#" aria-label="Fechar"></a>
    <article class="modal" role="dialog" aria-modal="true">
      <a class="modal__fechar" href="#" aria-label="Fechar">&times;</a>
      <h2 class="modal__titulo">Novo pagamento</h2>
      <form method="post">
        <label class="label"><strong>Data do pagamento</strong></label>
        <input type="date" name="dataPagamento" class="campo">
        <label class="label"><strong>Valor</strong></label>
        <input type="number" name="valor" class="campo">
        <!-- <div class="acao"> -->
        <button type="submit" name="gravar" class="botao">Guardar</button>
        <!-- </div> -->
      </form>
    </article>
  </div>
  <!-- fim da class modal -->
</body>

</html>