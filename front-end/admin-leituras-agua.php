<?php
include_once(__DIR__ . "/../back-end/Controller/leituraAguaController.php");
include_once(__DIR__ . "/../back-end/Controller/residenciaController.php");
include_once __DIR__ . '/../back-end/Controller/utilizadorController.php';

if (!$sessao->esta_logado()) {
    header("Location: login.php");
    exit;
}
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
$perfil = $_SESSION['perfil'];
$precoAgua = 50;

$residencias = listarResidencia();

if (isset($_POST['remover'])) {
    remocaoLeituraAgua($_POST['id']);
    header('Location: admin-leituras-agua.php');
    exit;
}

if (isset($_POST['guardar']) && !empty($_POST['id']) && !empty($_POST['idResidencia']) && !empty($_POST['data_leitura']) && !empty($_POST['leitura'])) {
    $custo = calcularCustoAgua($_POST['idResidencia'], $_POST['leitura'], $_POST['data_leitura']);
    $leitura = new LeituraAgua(
        $_POST['id'],
        $_POST['idResidencia'],
        $_POST['data_leitura'],
        $_POST['leitura'],
        $custo
    );
    edicaoLeituraAgua($leitura);
    header('Location: admin-leituras-agua.php');
    exit;
}

if (isset($_POST['gravar']) && !empty($_POST['idResidencia']) && !empty($_POST['data_leitura']) && !empty($_POST['leitura'])) {
    $custo = calcularCustoAgua($_POST['idResidencia'], $_POST['leitura'], $_POST['data_leitura']);
    $leitura = new LeituraAgua(
        null,
        $_POST['idResidencia'],
        $_POST['data_leitura'],
        $_POST['leitura'],
        $custo
    );
    criacaoLeituraAgua($leitura);
    header('Location: admin-leituras-agua.php');
    exit;
}

$leituras = listarLeituraAgua();
?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/admin-leituras-agua.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Leituras de água | Kaya Hina</title>

  <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body>
  <header class="cabecalho">
    <div class="contentor">
      <div class="cabecalho__linha">
        <nav class="menu"><a class="cabecalho__logo" href="#"><img src="assets/img/logo.png" alt="Kaya Hina"></a><a href="admin-inicio.php">Início</a><a
            href="admin-dependentes.php">Dependentes</a><a href="admin-manutencoes.php">Manutenções</a><a
            href="listarResidencias.php">Residências</a><a href="listarFacturas.php">Facturas</a><a href="admin-leituras-agua.php" class="ativo">Leituras de água</a><a
            href="admin-arrendamentos.php">Arrendamentos</a><a href="admin-avisos.php">Avisos e comunicados</a><a href="listarUtilizadores.php">Utilizadores</a><a href="logout.php">Sair</a></nav>

      </div>
      <div class="utilizador"><strong><?= isset($_SESSION['nome']) ? $_SESSION['nome'] : ''; ?></strong><?= $perfil ?></div>
    </div>
  </header>
  <main class="contentor">
    <p class="subtitulo-pagina">Gestão administrativa</p>
    <h1 class="titulo-pagina">Leituras de água</h1>
    <form method="get">
      <div class="ferramentas"><label class="sr-only" for="pesquisa">Pesquisar</label><input id="pesquisa" name="pesquisa" class="campo campo--pesquisa" type="search"
          placeholder="Adicione o conteúdo que deseja pesquisar"><a class="botao botao--pequeno"
          href="#modal-leitura" style="font-size:.7rem;padding:1rem 2.2rem">+ Adicionar nova leitura</a>
      </div>
    </form>
    <div class="tabela-caixa">
      <table class="tabela">
        <thead>
          <tr>
            <th>ID</th>
            <th>ID da residência</th>
            <th>Data leitura</th>
            <th>Leitura</th>
            <th>Consumo me MT</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($leituras) == 0) { ?>
            <tr>
              <td colspan="8">SEM NENHUMA LEITURA REGISTADA</td>
            </tr>
          <?php } else { ?>
            <?php foreach ($leituras as $leitura) { ?>
              <tr>
                <td><?= $leitura->getIdLeituraAgua() ?></td>
                <td>Residência<?= $leitura->getIdResidencia() ?></td>
                <td><?= date('d/m/Y', strtotime($leitura->getData_leitura())) ?></td>
                <td><?= $leitura->getLeitura() ?></td>
                <td><?= $leitura->getCusto()?></td>
                <td>
                  <div class="acoes">
                    <a href="#editar-<?= $leitura->getIdLeituraAgua() ?>" class="acao" aria-label="Editar leitura"><i class="ph ph-pencil-simple"></i></a>
                    <a href="#remover-<?= $leitura->getIdLeituraAgua() ?>" class="acao acao--remover" aria-label="Remover leitura"><i class="ph ph-trash"></i></a>
                  </div>
                </td>
              </tr>
          <?php }
          } ?>
        </tbody>
      </table>
    </div>
  </main>

  <?php foreach ($leituras as $leitura) { ?>
    <!-- MODAL EDITAR -->
    <div class="sobreposicao" id="editar-<?= $leitura->getIdLeituraAgua() ?>">
      <a class="sobreposicao__fechar" href="#" aria-label="Fechar modal"></a>
      <form class="modal" method="post">
        <a class="modal__fechar" href="#" aria-label="Fechar modal">&times;</a>
        <h2 class="modal__titulo">Editar leitura de água</h2>
        <input type="hidden" name="id" value="<?= $leitura->getIdLeituraAgua() ?>">
        <select class="campo" name="idResidencia" aria-label="Selecione a residência">
          <option value="" disabled>Selecione a residência</option>
          <?php foreach ($residencias as $residencia) { ?>
            <option value="<?= $residencia->getIdResidencia() ?>" <?= $residencia->getIdResidencia() == $leitura->getIdResidencia() ? 'selected' : '' ?>>
              Residência <?= $residencia->getIdResidencia() ?>
            </option>
          <?php } ?>
        </select>
        <input class="campo" type="date" name="data_leitura" value="<?= $leitura->getData_leitura() ?>" placeholder="Digita a data" aria-label="Digita a data">
        <input class="campo" type="text" name="leitura" value="<?= $leitura->getLeitura() ?>" placeholder="Leitura" aria-label="Leitura">
        <button class="botao" type="submit" name="guardar">Guardar</button>
      </form>
    </div>
    <!-- fim da modal -->

    <!-- MODAL REMOVER -->
    <div class="sobreposicao" id="remover-<?= $leitura->getIdLeituraAgua() ?>">
      <a class="sobreposicao__fechar" href="#" aria-label="Fechar modal"></a>
      <form class="modal" method="post">
        <a class="modal__fechar" href="#" aria-label="Fechar modal">&times;</a>
        <h2 class="modal__titulo">Remover leitura</h2>
        <input type="hidden" name="id" value="<?= $leitura->getIdLeituraAgua() ?>">
        <p>Deseja remover a leitura de <strong><?= date('d/m/Y', strtotime($leitura->getData_leitura())) ?></strong> da residência <strong><?= $leitura->getIdResidencia() ?></strong>?</p>
        <button class="botao" type="submit" name="remover">Remover</button>
      </form>
    </div>
    <!-- fim da modal -->
  <?php } ?>

  <!-- MODAL NOVO -->
  <div class="sobreposicao" id="modal-leitura">
    <a class="sobreposicao__fechar" href="#" aria-label="Fechar modal"></a>
    <form class="modal" method="post">
      <a class="modal__fechar" href="#" aria-label="Fechar modal">&times;</a>
      <h2 class="modal__titulo">Nova leitura de água</h2>
      <select class="campo" name="idResidencia" aria-label="Selecione a residência">
        <option value="" selected disabled>Selecione a residência</option>
        <?php foreach ($residencias as $residencia) { ?>
          <option value="<?= $residencia->getIdResidencia() ?>">Residência <?= $residencia->getIdResidencia() ?></option>
        <?php } ?>
      </select>
      <input class="campo" type="date" name="data_leitura" placeholder="Digita a data" aria-label="Digita a data">
      <input class="campo" type="text" name="leitura" placeholder="Leitura" aria-label="Leitura">
      <button class="botao" type="submit" name="gravar">Registar</button>
    </form>
  </div>
</body>

</html>