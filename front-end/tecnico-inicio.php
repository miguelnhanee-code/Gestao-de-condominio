<?php
include_once(__DIR__ . "/../back-end/Controller/utilizadorController.php");
include_once(__DIR__ . "/../back-end/Controller/tecnicoInicioController.php");

if (!$sessao->esta_logado() || !isset($_SESSION['perfil']) || $_SESSION['perfil'] !== 'Tecnico') {
  header("Location: login.php");
  exit;
}

function escaparInicioTecnico($valor)
{
  return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

$novosPedidos = contarPedidosTecnicoPorEstado('Em análise');
$pedidosRejeitados = contarPedidosTecnicoPorEstado('Rejeitado');
$pedidosAprovados = contarPedidosTecnicoPorEstado('Aceite');
$pedidosConcluidos = contarPedidosTecnicoPorEstado('Concluído');
$pedidosRecentes = listarPedidosRecentesTecnico();

$meses = array('Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez');
$mesInicial = (new DateTimeImmutable('first day of this month'))->modify('-6 months');
$mesSeguinte = (new DateTimeImmutable('first day of this month'))->modify('+1 month');
$pedidosPorMes = listarPedidosTecnicoPorMes(
  $mesInicial->format('Y-m-d'),
  $mesSeguinte->format('Y-m-d')
);

$dadosGrafico = array();
if ($pedidosPorMes !== false) {
  for ($indice = 0; $indice < 7; $indice++) {
    $mes = $mesInicial->modify('+' . $indice . ' months');
    $chaveMes = $mes->format('Y-m');
    $dadosGrafico[] = array(
      'mes' => $meses[(int) $mes->format('n') - 1],
      'total' => isset($pedidosPorMes[$chaveMes]) ? $pedidosPorMes[$chaveMes] : 0
    );
  }
}

$dashboardErro = $novosPedidos === null || $pedidosRejeitados === null ||
  $pedidosAprovados === null || $pedidosConcluidos === null ||
  $pedidosRecentes === false || $pedidosPorMes === false;
?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/tecnico-inicio.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Início – Técnico | Kaya Hina</title>

  <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body>
  <div class="dashboard">
    <header class="cabecalho">
      <div class="contentor">
        <div class="cabecalho__linha">
          <nav class="menu">
            <a class="cabecalho__logo" href="#"><img src="assets/img/logo.png" alt="Kaya Hina"></a>
            <a href="tecnico-inicio.php" class="ativo">Início</a>
            <a href="tecnico-manutencoes.php">Manutenções</a>
            <a href="logout.php">Sair</a>
            <!-- <a href="mensagens.php">Mensagens</a> -->
          </nav>
        </div>
        <br>
        <br>

        <div class="utilizador utilizador--bloco"><strong><?= escaparInicioTecnico(isset($_SESSION['nome']) ? $_SESSION['nome'] : 'Técnico') ?></strong>Técnico de manutenção</div>
      </div>
    </header>

    <main class="contentor">
      <section class="boas-vindas" >
        <div class="logo-sistema" ></div>
        <div>
          <p>Painel técnico</p>
          <h1 id="titulo-boas-vindas">Olá, <?= escaparInicioTecnico(isset($_SESSION['nome']) ? $_SESSION['nome'] : 'Técnico') ?>!</h1>
        </div>
      </section>

      <?php if ($dashboardErro) { ?>
        <p role="alert">Não foi possível carregar todos os dados do painel. Tente novamente mais tarde.</p>
      <?php } ?>

      <section class="indicadores" aria-label="Resumo técnico">
        <article class="indicador">
          <div class="indicador__topo"><span>Novos pedidos</span><span class="indicador__icone"><i class="ph ph-list-checks" aria-hidden="true"></i></span></div><strong><?= $novosPedidos === null ? '—' : $novosPedidos ?></strong>
        </article>
        <article class="indicador">
          <div class="indicador__topo"><span>Pedidos rejeitados</span><span class="indicador__icone"><i class="ph ph-x-circle" aria-hidden="true"></i></span></div><strong><?= $pedidosRejeitados === null ? '—' : $pedidosRejeitados ?></strong>
        </article>
        <article class="indicador">
          <div class="indicador__topo"><span>Pedidos aprovados</span><span class="indicador__icone"><i class="ph ph-check-circle" aria-hidden="true"></i></span></div><strong><?= $pedidosAprovados === null ? '—' : $pedidosAprovados ?></strong>
        </article>
        <article class="indicador">
          <div class="indicador__topo"><span>Pedidos concluídos</span><span class="indicador__icone"><i class="ph ph-checks" aria-hidden="true"></i></span></div><strong><?= $pedidosConcluidos === null ? '—' : $pedidosConcluidos ?></strong>
        </article>
      </section>

      <!-- <div class="painel-principal">
        <section class="cartao grafico-cartao" aria-labelledby="titulo-pedidos">
          <div class="cartao__cabecalho">
            <div>
              <h2 id="titulo-pedidos">Pedidos por mês</h2>
            </div>
          </div>
          <div class="grafico" id="grafico-pedidos" data-meses="<?= escaparInicioTecnico(json_encode($dadosGrafico)) ?>">
            <div class="eixo-y" aria-hidden="true"></div>
            <div class="grafico__area" aria-label="Pedidos de manutenção nos últimos sete meses"></div>
          </div>
        </section>

        <section class="cartao vendas" aria-labelledby="titulo-recentes">
          <div class="cartao__cabecalho">
            <div>
              <p class="eyebrow">Fila de trabalho</p>
              <h2 id="titulo-recentes">Pedidos recentes</h2>
            </div><a href="tecnico-manutencoes.php">Ver todos</a>
          </div>
          <div class="vendas__lista">
            <?php if ($pedidosRecentes === false) { ?>
              <p>Dados dos pedidos indisponíveis.</p>
            <?php } elseif (count($pedidosRecentes) === 0) { ?>
              <p>Não há pedidos de manutenção registados.</p>
            <?php } else { ?>
              <?php foreach ($pedidosRecentes as $indice => $pedido) {
                $cores = array('verde', 'azul', 'rosa');
                $data = strtotime($pedido['data_pedido']);
                $dataLegivel = $data ? date('d/m/Y', $data) : $pedido['data_pedido'];
              ?>
                <article class="venda">
                  <div class="venda__miniatura venda__miniatura--<?= $cores[$indice] ?>"><i class="ph ph-wrench" aria-hidden="true"></i></div>
                  <div class="venda__dados">
                    <strong><?= escaparInicioTecnico($pedido['nome'] ? $pedido['nome'] : 'Utilizador') ?></strong>
                    <span>Residência #<?= escaparInicioTecnico($pedido['idResidencia']) ?> · <?= escaparInicioTecnico($dataLegivel) ?></span>
                  </div>
                  <span class="venda__valor"><?= escaparInicioTecnico($pedido['estado']) ?></span>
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