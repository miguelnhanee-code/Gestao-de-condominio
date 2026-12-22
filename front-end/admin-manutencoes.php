<?php
include_once(__DIR__ . "/../back-end/Controller/solicitarManutencaoController.php");
include_once __DIR__ . '/../back-end/Controller/utilizadorController.php';

if (!$sessao->esta_logado()) {
  header("Location: login.php");
  exit;
}
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
$perfil = $_SESSION['perfil'];

$nomes = array();
foreach (listarUtilizador() as $utilizador) {
  $nomes[$utilizador->getIdUtilizador()] = $utilizador->getNome();
}

$pesquisa = $_GET['pesquisa'] ?? '';
$pedidos = array();
foreach (listarPedidoManutencao() as $pedido) {
  $nomeUtilizador = $nomes[$pedido->getIdUtilizador()] ?? '';
  if (
    $pesquisa === '' ||
    stripos($nomeUtilizador, $pesquisa) !== false ||
    stripos($pedido->getIdResidencia(), $pesquisa) !== false ||
    stripos($pedido->getData_pedido(), $pesquisa) !== false ||
    stripos($pedido->getEstado(), $pesquisa) !== false
  ) {
    array_push($pedidos, $pedido);
  }
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/admin-manutencoes.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manutenções | Kaya Hina</title>

  <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body>
  <header class="cabecalho">
    <div class="contentor">
      <div class="cabecalho__linha">
        <nav class="menu"><a class="cabecalho__logo" href="#"><img src="assets/img/logo.png" alt="Kaya Hina"></a><a href="admin-inicio.php">Início</a><a href="admin-dependentes.php">Dependentes</a><a href="admin-manutencoes.php" class="ativo">Manutenções</a><a href="listarResidencias.php">Residências</a><a href="listarFacturas.php">Facturas</a><a href="admin-leituras-agua.php">Leituras de água</a><a href="admin-arrendamentos.php">Arrendamentos</a><a href="admin-avisos.php">Avisos e comunicados</a><a href="listarUtilizadores.php">Utilizadores</a><a href="logout.php">Sair</a></nav>

      </div>
      <div class="utilizador"><strong><?= isset($_SESSION['nome']) ? $_SESSION['nome'] : ''; ?></strong><?= $perfil ?></div>
    </div>
  </header>
  <main class="contentor">
    <p class="subtitulo-pagina">Gestão administrativa</p>
    <h1 class="titulo-pagina">Manutenções</h1>
    <form method="get">
      <div class="ferramentas"><label class="sr-only" for="pesquisa">Pesquisar</label><input id="pesquisa" name="pesquisa" class="campo campo--pesquisa" type="search" placeholder="Adicione o conteúdo que deseja pesquisar" value="<?= htmlspecialchars($pesquisa) ?>"></div>
    </form>
    <div class="tabela-caixa">
      <table class="tabela ">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nome utilizador</th>
            <th>nome da residência</th>
            <th>Data</th>
            <th>Estado</th>
            <!-- <th>Ações</th> -->
          </tr>
        </thead>
        <tbody>
          <?php if (count($pedidos) == 0) { ?>
            <tr>
              <td colspan="6">SEM NENHUM PEDIDO REGISTADO</td>
            </tr>
          <?php } else { ?>
            <?php foreach ($pedidos as $pedido) { ?>
              <tr>
                <td><?= $pedido->getIdPedidoManutencao() ?></td>
                <td><?= $nomes[$pedido->getIdUtilizador()] ?? '' ?></td>
                <td> Residencia<?= $pedido->getIdResidencia() ?></td>
                <td><?= date('d/m/Y', strtotime($pedido->getData_pedido())) ?></td>
                <td><?= $pedido->getEstado() ?></td>
                <!-- <td><a class="botao botao--pequeno" href="#">Ver detalhes</a></td> -->
              </tr>
          <?php }
          } ?>
        </tbody>
      </table>
    </div>
  </main>
</body>

</html>