<?php

include_once(__DIR__ . "/../back-end/Controller/mensagemController.php");

session_start();

$mensagens = listarMensagem();
?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/mensagens.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mensagens | Kaya wa Hina</title>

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
          <a href="pedido-de-manutencao.php">Solicitar manutenção</a>
          <a href="mensagens.php" class="ativo">Mensagens</a>
          <a href="residente-consumo-energia.php">Consumo de energia</a>
          <a href="logout.php">Sair</a>
        </nav>
        <div class="utilizador"><strong><?= isset($_SESSION['nome']) ? $_SESSION['nome'] : ''; ?></strong>Residente</div>
      </div>
    </div>
  </header>

  <main class="contentor">
    <h1 class="mensagens__titulo">Mensagens</h1>
    <section class="mensagens">
      <?php if (count($mensagens) == 0) { ?>
        <p>SEM NENHUMA MENSAGEM REGISTADA</p>
      <?php } else { ?>
        <?php foreach ($mensagens as $mensagem) { ?>
          <article class="mensagem-cartao">
            <div class="mensagem-cartao__avatar" aria-hidden="true">A</div>
            <div class="mensagem-cartao__conteudo">
              <strong>Administrador</strong>
              <span>Tipo: <?= $mensagem->getTipo() ?></span>
            </div>
            <a class="botao botao--pequeno" href="#mensagem-<?= $mensagem->getIdMensagem() ?>">Ver Mensagem</a>
          </article>
      <?php }
      } ?>
    </section>
  </main>

  <?php for ($i = 0; $i < count($mensagens); $i++) { ?>
    <!-- MODAL MENSAGEM-->
    <div class="sobreposicao" id="mensagem-<?= $mensagens[$i]->getIdMensagem() ?>">
      <a class="sobreposicao__fechar" href="#" aria-label="Fechar mensagem"></a>
      <article class="modal mensagem-modal" role="dialog" aria-modal="true" aria-labelledby="mensagem-<?= $mensagens[$i]->getIdMensagem() ?>-titulo">
        <a class="modal__fechar" href="#" aria-label="Fechar mensagem">&times;</a>
        <h2 class="modal__titulo" id="mensagem-<?= $mensagens[$i]->getIdMensagem() ?>-titulo"><?= $mensagens[$i]->getTipo() ?></h2>
        <p><?= $mensagens[$i]->getConteudo() ?></p>
      </article>
    </div>
    <!-- fim da class modal -->
  <?php } ?>
</body>

</html>