<?php

include_once(__DIR__ . "/../back-end/Controller/arrendamentoController.php");

session_start();

if (isset($_POST['remover'])) {
  remocaoArrendamento($_POST['id']);
  header('Location: admin-arrendamentos.php');
  exit;
}

if (isset($_POST['guardar']) && !empty($_POST['id']) && !empty($_POST['data']) && !empty($_POST['estado'])) {
  $arrendamento = encontraArrendamento($_POST['id']);
  if ($arrendamento) {
    $arrendamento->setData_arrendamento($_POST['data']);
    $arrendamento->setEstado($_POST['estado']);
    edicaoArrendamento($arrendamento);
  }
  header('Location: admin-arrendamentos.php#');
  exit;
}

$arrendamentos = listarArrendamento();
?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/admin-arrendamentos.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Arrendamentos | Kaya Hina</title>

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
          <a href="admin-arrendamentos.php" class="ativo">Arrendamentos</a>
          <a href="admin-avisos.php">Avisos e comunicados</a>
          <a href="listarUtilizadores.php">Utilizadores</a>
          <a href="logout.php">Sair</a>
        </nav>
      </div>
      <div class="utilizador"><strong><?php if (isset($_SESSION['nome'])) {
                                        echo $_SESSION['nome'];
                                      } else {
                                        echo '';
                                      } ?></strong>Administrador</div>
    </div>
  </header>
  <main class="contentor">
    <p class="subtitulo-pagina">Gestão administrativa</p>
    <h1 class="titulo-pagina">Arrendamentos</h1>
    <div class="ferramentas"><label class="sr-only" for="pesquisa">Pesquisar</label><input id="pesquisa" class="campo campo--pesquisa" type="search"
        placeholder="Adicione o conteúdo que deseja pesquisar"></div>
    <div class="tabela-caixa">
      <table class="tabela ">
        <thead>
          <tr>
            <th>ID</th>
            <th>ID utilizador</th>
            <th>Nome da residência</th>
            <th>Data do arrendamento</th>
            <th>Estado</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($arrendamentos) == 0) { ?>
            <tr>
              <td colspan="6">SEM NENHUM ARRENDAMENTO REGISTADO</td>
            </tr>
          <?php } else { ?>
            <?php foreach ($arrendamentos as $arrendamento) { ?>
              <tr>
                <td><?= $arrendamento->getIdArrendamento() ?></td>
                <td><?= $arrendamento->getIdUtilizador() ?></td>
                <td>Residencia<?= $arrendamento->getIdResidencia() ?></td>
                <td><?= date('d/m/Y', strtotime($arrendamento->getData_arrendamento())) ?></td>
                <td><?= $arrendamento->getEstado() ?></td>
                <td>
                  <div class="acoes">
                    <a href="#editar-<?= $arrendamento->getIdArrendamento() ?>" class="acao" aria-label="Editar arrendamento"><i class="ph ph-pencil-simple"></i></a>
                    <a href="#remover-<?= $arrendamento->getIdArrendamento() ?>" class="acao acao--remover" aria-label="Remover arrendamento"><i class="ph ph-trash"></i></a>
                  </div>
                </td>
              </tr>
          <?php }
          } ?>
        </tbody>
      </table>

      <?php foreach ($arrendamentos as $arrendamento) { ?>
        <!-- MODAL EDITAR-->
        <div class="sobreposicao" id="editar-<?= $arrendamento->getIdArrendamento() ?>">
          <a class="sobreposicao__fechar" href="#" aria-label="Fechar"></a>
          <form class="modal" method="post">
            <a class="modal__fechar" href="#" aria-label="Fechar">&times;</a>
            <h1 class="modal__titulo">Editar arrendamento</h1>
            <div class="modal__grade">
              <div class="modal__campo">
                <label>Data do arrendamento</label>
                <input class="campo" name="data" type="date" value="<?= $arrendamento->getData_arrendamento() ?>">
              </div>
              <div class="modal__campo">
                <label>Estado</label>
                <select class="campo" name="estado">
                  <option <?php if ($arrendamento->getEstado() == 'Ativo') {
                            echo 'selected';
                          } ?>>Ativo</option>
                  <option <?php if ($arrendamento->getEstado() == 'Suspenso') {
                            echo 'selected';
                          } ?>>Suspenso</option>
                  <option <?php if ($arrendamento->getEstado() == 'Destico') {
                            echo 'selected';
                          } ?>>Destico</option>
                </select>
              </div>
            </div>
            <input type="hidden" name="id" value="<?= $arrendamento->getIdArrendamento() ?>">
            <div class="modal__acoes">
              <button class="botao" type="submit" name="guardar">Guardar alterações</button>
              <a class="botao botao--claro" href="#">Cancelar</a>
            </div>
          </form>
        </div>
        <!-- fim da class modal -->
      <?php } ?>

      <?php foreach ($arrendamentos as $arrendamento) { ?>
        <!-- MODAL REMOVER-->
        <div class="sobreposicao" id="remover-<?= $arrendamento->getIdArrendamento() ?>">
          <a class="sobreposicao__fechar" href="#" aria-label="Fechar"></a>
          <form class="modal" method="post">
            <a class="modal__fechar" href="#" aria-label="Fechar">&times;</a>
            <h1 class="modal__titulo">Remover arrendamento</h1>
            <p>Tem a certeza que deseja remover o arrendamento <strong><?= $arrendamento->getIdArrendamento() ?></strong>?</p>
            <input type="hidden" name="id" value="<?= $arrendamento->getIdArrendamento() ?>">
            <div class="modal__acoes">
              <button class="botao" type="submit" name="remover">Remover</button>
              <a class="botao botao--claro" href="#">Cancelar</a>
            </div>
          </form>
        </div>
        <!-- fim da class modal -->
      <?php } ?>

    </div>
  </main>
</body>

</html>