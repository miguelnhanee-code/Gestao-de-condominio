<?php
ob_start();
include_once(__DIR__ . "/../back-end/Controller/dependenteController.php");
include_once __DIR__ . '/../back-end/Controller/utilizadorController.php';

if (!$sessao->esta_logado()) {
  header("Location: login.php");
  exit;
}
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
$perfil = $_SESSION['perfil'] ?? '';

if (isset($_POST['remover'])) {
  remocaoDependente($_POST['id']);
  header('Location: admin-dependentes.php');
  exit;
}

if (isset($_POST['guardar']) && !empty($_POST['id']) && !empty($_POST['nome']) && !empty($_POST['parentesco']) && !empty($_POST['numero_bi']) && !empty($_POST['idUtilizador'])) {
  $dependente = new Dependente(
    $_POST['id'],
    $_POST['idUtilizador'],
    $_POST['nome'],
    $_POST['parentesco'],
    $_POST['numero_bi']
  );
  edicaoDependente($dependente);
  header('Location: admin-dependentes.php');
  exit;
}

if (isset($_POST['gravar']) && !empty($_POST['nome']) && !empty($_POST['parentesco']) && !empty($_POST['numero_bi']) && !empty($_POST['idUtilizador'])) {
  $dependente = new Dependente(
    null,
    $_POST['idUtilizador'],
    $_POST['nome'],
    $_POST['parentesco'],
    $_POST['numero_bi']
  );
  criacaoDependente($dependente);
  ob_end_clean();
  header('Location: admin-dependentes.php');
  exit;
}

$utilizadores = listarUtilizador();
$nomes = array();
foreach ($utilizadores as $utilizador) {
  $nomes[$utilizador->getIdUtilizador()] = $utilizador->getNome();
}

$pesquisa = $_GET['pesquisa'] ?? '';
$dependentes = array();
foreach (listarDependente() as $dependente) {
  $nomeCliente = $nomes[$dependente->getIdUtilizador()] ?? '';
  if (
    $pesquisa === '' ||
    stripos($nomeCliente, $pesquisa) !== false ||
    stripos($dependente->getNome(), $pesquisa) !== false ||
    stripos($dependente->getParentesco(), $pesquisa) !== false ||
    stripos($dependente->getNumeroBi(), $pesquisa) !== false
  ) {
    array_push($dependentes, $dependente);
  }
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/admin-dependentes.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dependentes | Kaya Hina</title>

  <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body>
  <header class="cabecalho">
    <div class="contentor">
      <div class="cabecalho__linha">
        <nav class="menu"><a class="cabecalho__logo" href="#"><img src="assets/img/logo.png" alt="Kaya Hina"></a><a href="admin-inicio.php">Início</a><a href="admin-dependentes.php"
            class="ativo">Dependentes</a><a href="admin-manutencoes.php">Manutenções</a><a href="listarResidencias.php">Residências</a><a href="listarFacturas.php">Facturas</a><a
            href="admin-leituras-agua.php">Leituras de água</a><a href="admin-arrendamentos.php">Arrendamentos</a><a
            href="admin-avisos.php">Avisos e comunicados</a><a href="listarUtilizadores.php">Utilizadores</a><a href="logout.php">Sair</a></nav>

      </div>
      <div class="utilizador"><strong><?= isset($_SESSION['nome']) ? $_SESSION['nome'] : ''; ?></strong><?= $perfil ?></div>
    </div>
  </header>
  <main class="contentor">
    <p class="subtitulo-pagina">Gestão administrativa</p>
    <h1 class="titulo-pagina">Dependentes</h1>
    <form method="get">
      <div class="ferramentas"><label class="sr-only" for="pesquisa">Pesquisar</label><input id="pesquisa" name="pesquisa" class="campo campo--pesquisa" type="search"
          placeholder="Adicione o conteúdo que deseja pesquisar" value="<?= htmlspecialchars($pesquisa) ?>"><a class="botao botao--pequeno"
          href="#modal-dependente" style="font-size:.7rem;padding:1rem 2.2rem">+ Adicionar novo dependente</a></div>
    </form>
    <div class="tabela-caixa">
      <table class="tabela ">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nome do cliente</th>
            <th>Nome do dependente</th>
            <th>Parentesco</th>
            <th>N.º do BI</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($dependentes) == 0) { ?>
            <tr>
              <td colspan="6">SEM NENHUM DEPENDENTE REGISTADO</td>
            </tr>
          <?php } else { ?>
            <?php foreach ($dependentes as $dependente) { ?>
              <tr>
                <td><?= $dependente->getIdDependente() ?></td>
                <td><?= $nomes[$dependente->getIdUtilizador()] ?? '' ?></td>
                <td><?= $dependente->getNome() ?></td>
                <td><?= $dependente->getParentesco() ?></td>
                <td><?= $dependente->getNumeroBi() ?></td>
                <td>
                  <div class="acoes"><a href="#editar-<?= $dependente->getIdDependente() ?>" class="acao" aria-label="Editar dependente"><i class="ph ph-pencil-simple"></i></a><a href="#remover-<?= $dependente->getIdDependente() ?>" class="acao acao--remover" aria-label="Remover dependente"><i class="ph ph-trash"></i></a></div>
                </td>
              </tr>
          <?php }
          } ?>
        </tbody>
      </table>
    </div>
  </main>

  <?php foreach ($dependentes as $dependente) { ?>
    <!-- MODAL EDITAR -->
    <div class="sobreposicao" id="editar-<?= $dependente->getIdDependente() ?>">
      <a class="sobreposicao__fechar" href="#" aria-label="Fechar modal"></a>
      <form class="modal" method="post">
        <a class="modal__fechar" href="#" aria-label="Fechar modal">&times;</a>
        <h2 class="modal__titulo">Editar dependente</h2>
        <input type="hidden" name="id" value="<?= $dependente->getIdDependente() ?>">
        <input class="campo" type="text" name="nome" value="<?= $dependente->getNome() ?>" placeholder="Nome completo do dependente"
          aria-label="Nome completo do dependente">
        <input class="campo" type="text" name="parentesco" value="<?= $dependente->getParentesco() ?>" placeholder="Grau de parentesco" aria-label="Grau de parentesco">
        <input class="campo" type="text" name="numero_bi" value="<?= $dependente->getNumeroBi() ?>" placeholder="N.º do BI" aria-label="N.º do BI">
        <select class="campo" name="idUtilizador" aria-label="Selecione o cliente">
          <option value="" disabled>Selecione o cliente</option>
          <?php foreach ($utilizadores as $utilizador) { ?>
            <?php if ($utilizador->getPerfil() == 'Residente') { ?>
              <option value="<?= $utilizador->getIdUtilizador() ?>" <?= $utilizador->getIdUtilizador() == $dependente->getIdUtilizador() ? 'selected' : '' ?>>
                <?= $utilizador->getNome() ?>
              </option>
            <?php } ?>
          <?php } ?>
        </select>
        <button class="botao" type="submit" name="guardar">Guardar</button>
      </form>
    </div>
    <!-- fim da modal -->

    <!-- MODAL REMOVER -->
    <div class="sobreposicao" id="remover-<?= $dependente->getIdDependente() ?>">
      <a class="sobreposicao__fechar" href="#" aria-label="Fechar modal"></a>
      <form class="modal" method="post">
        <a class="modal__fechar" href="#" aria-label="Fechar modal">&times;</a>
        <h2 class="modal__titulo">Remover dependente</h2>
        <input type="hidden" name="id" value="<?= $dependente->getIdDependente() ?>">
        <p>Deseja remover o dependente <strong><?= $dependente->getNome() ?></strong>?</p>
        <button class="botao" type="submit" name="remover">Remover</button>
      </form>
    </div>
    <!-- fim da modal -->
  <?php } ?>

  <!-- MODAL NOVO -->
  <div class="sobreposicao" id="modal-dependente">
    <a class="sobreposicao__fechar" href="#" aria-label="Fechar modal"></a>
    <form class="modal" method="post">
      <a class="modal__fechar" href="#" aria-label="Fechar modal">&times;</a>
      <h2 class="modal__titulo">Novo dependente</h2>
      <input class="campo" type="text" name="nome" placeholder="Nome completo do dependente"
        aria-label="Nome completo do dependente">
      <input class="campo" type="text" name="parentesco" placeholder="Grau de parentesco" aria-label="Grau de parentesco">
      <input class="campo" type="text" name="numero_bi" placeholder="N.º do BI" aria-label="N.º do BI">
      <select class="campo" name="idUtilizador" aria-label="Selecione o cliente">
        <option value="" selected disabled>Selecione o cliente</option>
        <?php foreach ($utilizadores as $utilizador) { ?>
          <?php if ($utilizador->getPerfil() == 'Residente') { ?>
            <option value="<?= $utilizador->getIdUtilizador() ?>"><?= $utilizador->getNome() ?></option>
          <?php } ?>
        <?php } ?>
      </select>
      <button class="botao" type="submit" name="gravar">Registar</button>
    </form>
  </div>
</body>

</html>