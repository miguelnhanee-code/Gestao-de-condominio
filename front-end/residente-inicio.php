<?php
include_once(__DIR__ . "/../back-end/Controller/utilizadorController.php");
include_once(__DIR__ . "/../back-end/Controller/residenteInicioController.php");

if (!$sessao->esta_logado() || !isset($_SESSION['perfil']) || $_SESSION['perfil'] !== 'Residente') {
  header("Location: login.php");
  exit;
}

function escaparInicioResidente($valor)
{
  return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

$idUtilizador = (int) $sessao->idUtilizador;
$mensagens = contarMensagensDashboardResidente($idUtilizador);
$pagamentosPendentes = contarPagamentosPendentesDashboardResidente($idUtilizador);
$pedidosManutencao = contarPedidosDashboardResidente($idUtilizador);
$dependentes = contarDependentesDashboardResidente($idUtilizador);
$residenciaAtiva = obterResidenciaAtivaDashboardResidente($idUtilizador);
$pagamentosRecentes = listarPagamentosRecentesDashboardResidente($idUtilizador);

$meses = array('Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez');
$mesInicial = (new DateTimeImmutable('first day of this month'))->modify('-6 months');
$mesSeguinte = (new DateTimeImmutable('first day of this month'))->modify('+1 month');
$dadosGrafico = array();
$mensagemGraficoVazio = 'Sem residência ativa para apresentar o consumo.';
$consumoPorMes = array();

if ($residenciaAtiva === false) {
  $consumoPorMes = false;
  $mensagemGraficoVazio = 'Não foi possível carregar os dados do gráfico.';
} elseif ($residenciaAtiva !== null) {
  $consumoPorMes = listarConsumoMensalDashboardResidente(
    $residenciaAtiva['idResidencia'],
    $mesInicial->format('Y-m-d'),
    $mesSeguinte->format('Y-m-d')
  );
  if ($consumoPorMes === false) {
    $mensagemGraficoVazio = 'Não foi possível carregar os dados do gráfico.';
  } else {
    for ($indice = 0; $indice < 7; $indice++) {
      $mes = $mesInicial->modify('+' . $indice . ' months');
      $chaveMes = $mes->format('Y-m');
      $dadosGrafico[] = array(
        'mes' => $meses[(int) $mes->format('n') - 1],
        'total' => isset($consumoPorMes[$chaveMes]) ? $consumoPorMes[$chaveMes] : 0
      );
    }
    $mensagemGraficoVazio = 'Sem consumo registado nos últimos sete meses.';
  }
}

$dashboardErro = $mensagens === null || $pagamentosPendentes === null ||
  $pedidosManutencao === null || $dependentes === null ||
  $residenciaAtiva === false || $pagamentosRecentes === false || $consumoPorMes === false;

$nomeResidente = 'Residente';
if (isset($_SESSION['nome'])) {
  $nomeResidente = $_SESSION['nome'];
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/residente-inicio.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Início – Residente | Kaya Hina</title>
  
  <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body>
  <div class="dashboard">
    <header class="cabecalho">
      <div class="contentor">
        <div class="cabecalho__linha">
          <nav class="menu">
            <a class="cabecalho__logo" href="#"><img src="assets/img/logo.png" alt="Kaya Hina"></a>
            <a href="residente-inicio.php" class="ativo">Início</a>
            <a href="residente-pagamentos.php">Pagamentos</a>
            <a href="pedido-de-manutencao.php">Solicitar manutenção</a>
            <a href="mensagens.php">Mensagens</a>
            <a href="residente-consumo-energia.php">Consumo de energia</a>
            <a href="logout.php">Sair</a>
          </nav>
        </div>
      </div>
    </header>

    <main class="contentor">
      <section class="boas-vindas" aria-labelledby="titulo-boas-vindas">
        <div>
          <p>Área do residente</p>
          <h1 id="titulo-boas-vindas">Olá, <?= escaparInicioResidente($nomeResidente) ?>!</h1>
          <?php if (is_array($residenciaAtiva)) { ?>
            <p>Residência ativa: <?= escaparInicioResidente($residenciaAtiva['tipologia']) ?> · #<?= escaparInicioResidente($residenciaAtiva['idResidencia']) ?></p>
          <?php } ?>
        </div>
      </section>

      <?php if ($dashboardErro) { ?>
        <p role="alert">Não foi possível carregar todos os dados do painel. Tente novamente mais tarde.</p>
      <?php } ?>

      <section class="indicadores" aria-label="Resumo do residente">
        <article class="indicador">
          <div class="indicador__topo">
            <span>Mensagens recebidas</span>
            <span class="indicador__icone">
              <i class="ph ph-envelope" aria-hidden="true"></i>
            </span></div>
            <strong><?php if ($mensagens === null) { echo '—'; } else { echo $mensagens; } ?></strong>
        </article>
        <article class="indicador">
          <div class="indicador__topo"><span>Pagamentos pendentes</span><span class="indicador__icone"><i class="ph ph-wallet" aria-hidden="true"></i></span></div><strong><?php if ($pagamentosPendentes === null) { echo '—'; } else { echo $pagamentosPendentes; } ?></strong>
        </article>
        <article class="indicador">
          <div class="indicador__topo"><span>Pedidos de manutenção</span><span class="indicador__icone"><i class="ph ph-wrench" aria-hidden="true"></i></span></div><strong><?php if ($pedidosManutencao === null) { echo '—'; } else { echo $pedidosManutencao; } ?></strong>
        </article>
        <article class="indicador">
          <div class="indicador__topo"><span>Dependentes</span><span class="indicador__icone"><i class="ph ph-users" aria-hidden="true"></i></span></div><strong><?php if ($dependentes === null) { echo '—'; } else { echo $dependentes; } ?></strong>
        </article>
      </section>

      <div class="painel-principal">
      
      </div>

    </main>
  </div>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="js/dashboard-graficos.js"></script>
</body>

</html>
