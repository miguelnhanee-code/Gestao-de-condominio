<?php
include_once(__DIR__ . "/../back-end/Controller/utilizadorController.php");
include_once(__DIR__ . "/../back-end/Controller/dashboardController.php");

if (!$sessao->esta_logado() || !isset($_SESSION['perfil']) || $_SESSION['perfil'] !== 'Administrador') {
  header("Location: login.php");
  exit;
}

$dashboardErro = false;
$pedidosPendentes = $residenciasLivres = $pagamentosPendentes = $manutencoesAtivas = null;
$dadosGrafico = array();
$pedidosPendentes = contarPedidosPendentesDashboard();
$residenciasLivres = contarResidenciasLivresDashboard();
$pagamentosPendentes = contarPagamentosPendentesDashboard();
$manutencoesAtivas = contarManutencoesAtivasDashboard();
$pagamentosRecentes = listarPagamentosRecentesDashboard();

$meses = array('Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez');
$mesInicial = (new DateTimeImmutable('first day of this month'))->modify('-6 months');
$mesSeguinte = (new DateTimeImmutable('first day of this month'))->modify('+1 month');
$inicioPeriodo = $mesInicial->format('Y-m-d');
$fimPeriodo = $mesSeguinte->format('Y-m-d');
$pedidosPorMes = listarPedidosPorMesDashboard($inicioPeriodo, $fimPeriodo);

if ($pedidosPendentes === null || $residenciasLivres === null || $pagamentosPendentes === null ||
  $manutencoesAtivas === null || $pagamentosRecentes === false || $pedidosPorMes === false) {
  $dashboardErro = true;
} else {
  for ($indice = 0; $indice < 7; $indice++) {
    $mes = $mesInicial->modify('+' . $indice . ' months');
    $chaveMes = $mes->format('Y-m');
    $dadosGrafico[] = array(
      'mes' => $meses[(int) $mes->format('n') - 1],
      'total' => isset($pedidosPorMes[$chaveMes]) ? $pedidosPorMes[$chaveMes] : 0
    );
  }
}

function escaparDashboard($valor)
{
  return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/admin-inicio.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Início – Administrador | Kaya Hina</title>

  <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body>
  <div class="dashboard">
    <header class="cabecalho">
      <div class="contentor">
        <div class="cabecalho__linha">
          <nav class="menu">
            <a class="cabecalho__logo" href="#"><img src="assets/img/logo.png" alt="Kaya Hina"></a>
            <a href="admin-inicio.php" class="ativo">Início</a>
            <a href="admin-dependentes.php">Dependentes</a>
            <a href="admin-manutencoes.php">Manutenções</a>
            <a href="listarResidencias.php">Residências</a>
            <a href="listarFacturas.php">Facturas</a>
            <a href="admin-leituras-agua.php">Leituras de água</a>
            <a href="admin-arrendamentos.php">Arrendamentos</a>
            <a href="admin-avisos.php">Avisos e comunicados</a>
            <a href="listarUtilizadores.php">Utilizadores</a>
            <a href="logout.php">Sair</a>
          </nav>
        </div>
      </div>
    </header>

    <main class="contentor">
      <section class="boas-vindas" aria-labelledby="titulo-boas-vindas">
        <div>
          <p>Painel administrativo</p>
          <p class="subtitulo-pagina">Gestão administrativa</p>
          <h1 id="titulo-boas-vindas">Olá, <?= escaparDashboard(isset($_SESSION['nome']) ? $_SESSION['nome'] : 'Administrador') ?>!</h1>
        </div>
      </section>

      <?php if ($dashboardErro) { ?>
        <p role="alert">Não foi possível carregar todos os dados do painel. Tente novamente mais tarde.</p>
      <?php } ?>

      <section class="indicadores" aria-label="Resumo administrativo">
        <article class="indicador">
          <div class="indicador__topo"><span>Pedidos pendentes</span><span class="indicador__icone"><i class="ph ph-list-checks" aria-hidden="true"></i></span></div>
          <strong><?= $pedidosPendentes === null ? '—' : $pedidosPendentes ?></strong>
        </article>
        <article class="indicador">
          <div class="indicador__topo"><span>Residências livres</span><span class="indicador__icone"><i class="ph ph-house" aria-hidden="true"></i></span></div>
          <strong><?= $residenciasLivres === null ? '—' : $residenciasLivres ?></strong>
        </article>
        <article class="indicador">
          <div class="indicador__topo"><span>Pagamentos pendentes</span><span class="indicador__icone"><i class="ph ph-wallet" aria-hidden="true"></i></span></div>
          <strong><?= $pagamentosPendentes === null ? '—' : $pagamentosPendentes ?></strong>
        </article>
        <article class="indicador">
          <div class="indicador__topo"><span>Manutenções em curso</span><span class="indicador__icone"><i class="ph ph-wrench" aria-hidden="true"></i></span></div>
          <strong><?= $manutencoesAtivas === null ? '—' : $manutencoesAtivas ?></strong>
        </article>
      </section>

      <!-- <div class="painel-principal">
        <section class="cartao grafico-cartao" aria-labelledby="titulo-manutencoes">
          <div class="cartao__cabecalho">
            <div>
              <p class="eyebrow">Atividade</p>
              <h2 id="titulo-manutencoes">Pedidos por mês</h2>
            </div>
          </div>
          <div class="grafico" id="grafico-manutencoes" data-meses="<?= escaparDashboard(json_encode(array_values($dadosGrafico))) ?>">
            <div class="eixo-y" aria-hidden="true"></div>
            <div class="grafico__area" aria-label="Pedidos de manutenção nos últimos sete meses"></div>
          </div>
        </section>

        <section class="cartao vendas" aria-labelledby="titulo-pagamentos">
          <div class="cartao__cabecalho">
            <div>
              <p class="eyebrow">Financeiro</p>
              <h2 id="titulo-pagamentos">Pagamentos recentes</h2>
            </div><a href="listarFacturas.php">Ver todos</a>
          </div>
          <div class="vendas__lista">
              <?php if ($pagamentosRecentes === false) { ?>
                <p>Não foi possível carregar os pagamentos.</p>
              <?php } elseif (count($pagamentosRecentes) === 0) { ?>
              <p>Não há pagamentos registados.</p>
            <?php } else { ?>
              <?php foreach ($pagamentosRecentes as $indice => $pagamento) {
                $icones = array('ph-money', 'ph-wallet', 'ph-receipt');
                $cores = array('verde', 'azul', 'rosa');
                $data = strtotime($pagamento['data_pagamento']);
                $dataLegivel = $data ? date('d/m/Y', $data) : $pagamento['data_pagamento'];
                $valor = number_format((float) $pagamento['valor'], 2, ',', '.') . ' MT';
              ?>
                <article class="venda">
                  <div class="venda__miniatura venda__miniatura--<?= $cores[$indice] ?>"><i class="ph <?= $icones[$indice] ?>" aria-hidden="true"></i></div>
                  <div class="venda__dados">
                    <strong>Factura #<?= escaparDashboard($pagamento['idFactura']) ?></strong>
                    <span><?= escaparDashboard($pagamento['metodo']) ?> · <?= escaparDashboard($dataLegivel) ?> · <?= escaparDashboard($pagamento['estado']) ?></span>
                  </div>
                  <span class="venda__valor"><?= escaparDashboard($valor) ?></span>
                </article>
              <?php } ?>
            <?php } ?>
          </div>
        </section>
      </div> -->

    </main>
  </div>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="js/dashboard-graficos.js"></script>
</body>

</html>
