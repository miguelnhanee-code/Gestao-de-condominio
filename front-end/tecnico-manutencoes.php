<?php

include_once(__DIR__ . "/../back-end/Controller/solicitarManutencaoController.php");
include_once(__DIR__ . "/../back-end/Controller/utilizadorController.php");
// include_once __DIR__ . '/../controller/controllerLogin.php';

if (!$sessao->esta_logado()) {
  header("Location: Login.php");
  exit;
}
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$perfil = $_SESSION['perfil'];

if (isset($_POST['guardar']) && !empty($_POST['id']) && !empty($_POST['estado'])) {
  $pedido = encontraPedidoManutencao($_POST['id']);
  if ($pedido) {
    $pedido->setEstado($_POST['estado']);
    edicaoPedidoManutencao($pedido);
  }
  header('Location: tecnico-manutencoes.php#');
  exit;
}

$pedidos = listarPedidoManutencao();
?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/tecnico-manutencoes.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manutenções – Técnico | Kaya Hina</title>

  <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body>
  <header class="cabecalho">
    <div class="contentor">
      <div class="cabecalho__linha">
        <nav class="menu"><a class="cabecalho__logo" href="#"><img src="assets/img/logo.png" alt="Kaya Hina"></a>
          <a href="tecnico-inicio.php">Início</a>
          <a href="tecnico-manutencoes.php" class="ativo">Manutenções</a>
          <a href="logout.php">Sair</a>
          <!-- <a href="mensagens.php">Mensagens</a> -->
        </nav>

      </div>
      <div class="utilizador utilizador--bloco"><strong><?= isset($_SESSION['nome']) ? $_SESSION['nome'] : ''; ?></strong>Técnico de manutenção</div>
    </div>
  </header>
  <main class="contentor">
    <h1 class="titulo-pagina">Manutenções</h1>
    <div class="ferramentas"><label class="sr-only" for="pesquisa">Pesquisar</label><input id="pesquisa" class="campo campo--pesquisa" type="search" placeholder="Adicione o conteúdo que deseja pesquisar"></div>
    <div class="tabela-caixa">
      <!-- <table class="tabela ">
        <thead>
          <tr>
            <th>ID</th>
            <th>ID utilizador</th>
            <th>ID da residência</th>
            <th>Data</th>
            <th>Estado</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($pedidos) == 0) { ?>
            <tr>
              <td colspan="6">SEM NENHUM PEDIDO DE MANUTENÇÃO REGISTADO</td>
            </tr>
          <?php } else { ?>
            <?php foreach ($pedidos as $pedido) { ?>
              <tr>
                <td><?= $pedido->getIdPedidoManutencao() ?></td>
                <td><?= $pedido->getIdUtilizador() ?></td>
                <td><?= $pedido->getIdResidencia() ?></td>
                <td><?= $pedido->getData_pedido() ?></td>
                <td><?= $pedido->getEstado() ?></td>
                <td>
                  <a class="botao botao--pequeno" href="#detalhes-<?= $pedido->getIdPedidoManutencao() ?>">Ver detalhes</a>
                  <a class="botao botao--claro botao--pequeno" href="#estado-<?= $pedido->getIdPedidoManutencao() ?>">Alterar estados</a>
                </td>
              </tr>
          <?php }
          } ?>
        </tbody>
      </table> -->

      <?php for ($i = 0; $i < count($pedidos); $i++) { ?>
        <!-- MODAL DETALHES-->
        <div class="modalFundo" id="detalhes-<?= $pedidos[$i]->getIdPedidoManutencao() ?>">
          <div class="modalCaixa">
            <div class="modalTopo">
              <h2 class="titulo">Detalhes do pedido</h2>
              <!-- <a href="#" class="modalFechar">x</a> -->
            </div>
            <div class="campo">
              <p><strong>ID do pedido:</strong> <?= $pedidos[$i]->getIdPedidoManutencao() ?></p>
              <p><strong>ID utilizador:</strong> <?= $pedidos[$i]->getIdUtilizador() ?></p>
              <p><strong>ID da residência:</strong> <?= $pedidos[$i]->getIdResidencia() ?></p>
              <p><strong>Descrição:</strong> <?= $pedidos[$i]->getDescricao() ?></p>
              <p><strong>Data:</strong> <?= $pedidos[$i]->getData_pedido() ?></p>
              <p><strong>Estado:</strong> <?= $pedidos[$i]->getEstado() ?></p>

              <!-- <div class="campo">
                <div class="campoTipo">
                  <label class="label"><strong>Estado</strong></label>
                </div> -->
                <form method="post">
                   <label class="label"><strong>Estado</strong></label>
                  <select name="estado" class="campo">
                    <option value="Aceite" <?= $pedidos[$i]->getEstado() == 'Aceite' ? 'selected' : '' ?>>Aceite</option>
                    <option value="Rejeitado" <?= $pedidos[$i]->getEstado() == 'Rejeitado' ? 'selected' : '' ?>>Rejeitado</option>
                    <option value="Concluído" <?= $pedidos[$i]->getEstado() == 'Concluído' ? 'selected' : '' ?>>Concluído</option>
                  </select>
                  <input type="hidden" name="id" value="<?= $pedidos[$i]->getIdPedidoManutencao() ?>">
                  <div class="acao">
                    <button name="guardar" type="submit" class="botao">Guardar</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        <!-- fim da class modal -->
      <?php } ?>




    </div>
  </main>
</body>

</html>