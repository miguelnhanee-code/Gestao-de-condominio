<?php
include_once(__DIR__ . "/../back-end/Controller/mensagemController.php");
include_once __DIR__ . '/../back-end/Controller/utilizadorController.php';

if (!$sessao->esta_logado()) {
  header("Location: login.php");
  exit;
}
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
$perfil = $_SESSION['perfil'];

$mensagens = listarMensagem();

if (isset($_POST['gravar']) && !empty($_POST['tipo-mensagem']) && !empty($_POST['conteudo-mensagem'])) {
  $mensagem = new Mensagem(
    null,
    $_SESSION['idUtilizador'],
    $_POST['tipo-mensagem'],
    $_POST['conteudo-mensagem'],
    date('Y-m-d')
  );
  criacaoMensagem($mensagem);
  header('Location: admin-avisos.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/admin-avisos.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Emitir mensagens | Kaya Hina</title>

  <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body>
  <header class="cabecalho">
    <div class="contentor">
      <div class="cabecalho__linha">
        <nav class="menu">
          <a class="cabecalho__logo" href="#"><img src="assets/img/logo.png" alt="Kaya Hina"></a>
          <a href="admin-inicio.php">Início</a>
          <a href="admin-dependentes.php">Dependentes</a>
          <a href="admin-manutencoes.php">Manutenções</a>
          <a href="listarResidencias.php">Residências</a>
          <a href="listarFacturas.php">Facturas</a>
          <a href="admin-leituras-agua.php">Leituras de água</a>
          <a href="admin-arrendamentos.php">Arrendamentos</a>
          <a href="admin-avisos.php" class="ativo">Avisos e comunicados</a>
          <a href="listarUtilizadores.php">Utilizadores</a>
          <a href="logout.php">Sair</a>
        </nav>
      </div>
      <div class="utilizador"><strong><?= isset($_SESSION['nome']) ? $_SESSION['nome'] : ''; ?></strong><?= $perfil ?></div>
    </div>
  </header>

  <main class="contentor">
    <p class="subtitulo-pagina">Gestão administrativa</p>
    <div class="cabecalho-pagina">
      <h1 class="titulo-pagina">Emitir mensagens</h1>
      <a class="botao" href="#modal-nova-mensagem">
        <i class="ph ph-plus" aria-hidden="true"></i>
        Nova mensagem
      </a>
    </div>

    <div class="tabela-caixa">
      <table class="tabela">
        <thead>
          <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>Conteúdo</th>
            <th>Data</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($mensagens) == 0) { ?>
            <tr>
              <td colspan="4">SEM NENHUMA MENSAGEM REGISTADA</td>
            </tr>
          <?php } else { ?>
            <?php foreach ($mensagens as $mensagem) { ?>
              <tr>
                <td><?= $mensagem->getIdMensagem() ?></td>
                <td><?= $mensagem->getTipo() ?></td>
                <td><?= $mensagem->getConteudo() ?></td>
                <td><?= date('d/m/Y', strtotime($mensagem->getData_envio())) ?></td>
              </tr>
          <?php }
          } ?>
        </tbody>
      </table>
    </div>
  </main>

  <!-- MODAL NOVO -->
  <div class="sobreposicao" id="modal-nova-mensagem">
    <a class="sobreposicao__fechar" href="#" aria-label="Fechar modal"></a>
    <form class="modal" action="#" method="post">
      <a class="modal__fechar" href="#" aria-label="Fechar modal">&times;</a>
      <h2 class="modal__titulo">Nova mensagem</h2>
      <label for="tipo-mensagem">Tipo da mensagem</label>
      <input class="campo" id="tipo-mensagem" name="tipo-mensagem" type="text"
        placeholder="Tipo da mensagem">
      <label for="conteudo-mensagem">Conteúdo da mensagem</label>
      <textarea class="campo" id="conteudo-mensagem" name="conteudo-mensagem"
        placeholder="Digite o conteúdo da mensagem"></textarea>
      <div class="modal__acoes">
        <button class="botao" type="submit" name="gravar">Enviar</button>
        <a class="botao botao--claro" href="#">Cancelar</a>
      </div>
    </form>
  </div>
</body>

</html>