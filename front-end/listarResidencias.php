<?php

include_once(__DIR__ . "/../back-end/Controller/residenciaController.php");

if (isset($_GET['remover'])) {
  remocaoResidencia($_GET['remover']);
  header('Location: listarResidencias.php');
  exit;
}

$residencias = listarResidencia();

?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/listarResidencias.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Residências | Kaya Hina</title>
  
  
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
          <a href="listarResidencias.php" class="ativo">Residências</a>
          <a href="listarFacturas.php">Facturas</a>
          <a href="admin-leituras-agua.php">Leituras de água</a>
          <a href="admin-arrendamentos.php">Arrendamentos</a>
          <a href="admin-avisos.php">Avisos e comunicados</a>
          <a href="listarUtilizadores.php">Utilizadores</a>
          <a href="logout.php">Sair</a>
        </nav>
      </div>
      <div class="utilizador"><strong>Gil Tembe</strong>Administrador</div>
    </div>
  </header>

  <main class="contentor residencias">
    <div class="residencias__cabecalho">
      <div>
        <p class="subtitulo-pagina">Gestão administrativa</p>
        <h1>Residências</h1>
      </div>
      <a class="botao" href="cadastrarResidencia.php">
        <i class="ph ph-plus" aria-hidden="true"></i>
        Registar residência
      </a>
    </div>

    <div class="residencias__ferramentas">
      <label class="pesquisa-label">
        <span class="sr-only">Pesquisar residências</span>
        <input class="campo campo--pesquisa" type="search" value=""
          placeholder="Pesquisar por tipologia, descrição ou contador...">
      </label>

      <label class="filtro-tipologia">
        <span>Tipologia</span>
        <select>
          <option>Todas as tipologias</option>
          <option>T1</option>
          <option>T2</option>
          <option>T3</option>
          <option>Vivenda T4</option>
        </select>
      </label>

    </div>

    <div class="tabela-caixa">
      <table class="tabela">
        <thead>
          <tr>
            <th>NOME</th>
            <th>Foto</th>
            <th>Tipologia</th>
            <th>Descrição</th>
            <th>Valor mensal</th>
            <th>N.º do contador</th>
            <th>Estado</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($residencias as $residencia) { ?>
            <tr>
              <td><strong> <small>Residencia</small><?= $residencia->getIdResidencia() ?></strong></td>
              <td><img class="residencia-foto" src="<?= $residencia->getFoto() ?>" ></td>
              <td><strong><?= $residencia->getTipologia() ?></strong></td>
              <td><?= $residencia->getDescricao() ?></td>
              <td><?= $residencia->getValorMensal() ?></td>
              <td><?= $residencia->getContadorAgua() ?></td>
              <td><span class="estado"><?= $residencia->getEstado() ?></span></td>
              <td>
                <div class="acoes">
                  <a href="#modal-editar-residencia" onclick="document.querySelector('.modal-iframe').src = 'editarResidencia.php?id=<?= $residencia->getIdResidencia() ?>#modal-editar-residencia';" class="acao" aria-label="Editar residência"><i class="ph ph-pencil-simple"></i></a>
                  <a href="listarResidencias.php?remover=<?= $residencia->getIdResidencia() ?>" onclick="return confirm('Tem a certeza que deseja remover esta residência?');" class="acao acao--remover" aria-label="Remover residência"><i class="ph ph-trash"></i></a>
                </div>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </main>
  <span id="fechar" class="fechar-alvo"></span>
  <div class="sobreposicao sobreposicao--iframe" id="modal-editar-residencia">
    <iframe class="modal-iframe" src="editarResidencia.php#modal-editar-residencia" title="Editar residência" scrolling="no"></iframe>
  </div>
</body>

</html>
