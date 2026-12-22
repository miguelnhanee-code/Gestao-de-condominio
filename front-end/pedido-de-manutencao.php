<?php
// ob_start();  
include_once(__DIR__ . "/../back-end/Controller/solicitarManutencaoController.php");
include_once(__DIR__ . "/../back-end/Controller/arrendamentoController.php");
include_once __DIR__ . '/../back-end/Controller/utilizadorController.php';

// if (!$sessao->esta_logado()) {
//   header("Location: Login.php");
//   exit;
// }
// header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
// header("Pragma: no-cache");

$perfil = $_SESSION['perfil'] ?? '';
$idUtilizador = $_SESSION['idUtilizador'] ?? 0;
$arrendamentoAtivo = encontraArrendamentoAtivo($idUtilizador);
$idResidencia = $arrendamentoAtivo ? $arrendamentoAtivo->getIdResidencia() : null;

if (isset($_POST['gravar']) && !empty($_POST['descricao']) && $idResidencia) {
  $pedido = new PedidoManutencao(
    null,
    $idUtilizador,
    $idResidencia,
    $_POST['descricao'],
    date('Y-m-d'),
    'Em análise',
    null
  );
  criacaoPedidoManutencao($pedido);
  ob_end_clean();
  header('Location: pedido-de-manutencao.php');
  exit;
}

$pedidos = listarPedidoManutencao();
?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/pedido-de-manutencao.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Solicitação de manutenção | Kaya Hina</title>

  <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body>
  <header class="cabecalho">
    <div class="contentor">
      <div class="cabecalho__linha">
        <nav class="menu">
          <a class="cabecalho__logo" href="#"><img src="assets/img/logo.png" alt="Kaya Hina"></a>
          <a href="residente-inicio.php">Início</a>
          <a href="residente-pagamentos.php">Pagamentos</a>
          <a href="pedido-de-manutencao.php" class="ativo">Solicitar manutenção</a>
          <a href="mensagens.php">Mensagens</a>
          <a href="residente-consumo-energia.php">Consumo de energia</a>
          <a href="logout.php">Sair</a>
        </nav>
        <div class="utilizador"><strong><?= isset($_SESSION['nome']) ? $_SESSION['nome'] : ''; ?></strong><?= $perfil ?></div>
      </div>
    </div>
  </header>

  <main class="contentor">
    <div class="cabecalho-pagina">
      <h1 class="titulo-pagina">Solicitação de manutenção</h1>
      <a class="botao" href="#modal-manutencao">
        <i class="ph ph-plus" aria-hidden="true"></i>
        Novo pedido
      </a>
    </div>

    <div class="tabela-caixa">
      <table class="tabela">
        <thead>
          <tr>
            <th>ID</th>
            <th>Descrição</th>
            <th>Data</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody>
          <?php $total = 0; ?>
          <?php foreach ($pedidos as $pedido) { ?>
            <?php if ($pedido->getIdUtilizador() == $idUtilizador) { ?>
              <?php $total++; ?>
              <tr>
                <td><?= $pedido->getIdPedidoManutencao() ?></td>
                <td><?= $pedido->getDescricao() ?></td>
                <td><?= date('d/m/Y', strtotime($pedido->getData_pedido())) ?></td>
                <td><?= $pedido->getEstado() ?></td>
              </tr>
            <?php } ?>
          <?php } ?>
          <?php if ($total == 0) { ?>
            <tr>
              <td colspan="4">SEM NENHUM PEDIDO REGISTADO</td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </main>

  <div class="sobreposicao" id="modal-manutencao">
    <a class="sobreposicao__fechar" href="#" aria-label="Fechar modal"></a>
    <form class="modal" method="post">
      <a class="modal__fechar" href="#" aria-label="Fechar modal">&times;</a>
      <h2 class="modal__titulo">Novo pedido de manutenção</h2>
      <label for="descricao">Descrição do problema</label>
      <textarea class="campo" id="descricao" name="descricao" placeholder="Descreva o problema..." required></textarea>
      <div class="modal__acoes">
        <button class="botao" type="submit" name="gravar">Enviar pedido</button>
        <a class="botao botao--claro" href="#">Cancelar</a>
      </div>
    </form>
  </div>
</body>

</html>