<?php

include_once(__DIR__ . "/../back-end/Controller/utilizadorController.php");

if (isset($_GET['remover'])) {
  remocaoUtilizador($_GET['remover']);
  header('Location: listarUtilizadores.php');
  exit;
}

$utilizadores = listarUtilizador();

?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/listarUtilizadores.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Utilizadores | Kaya Hina</title>
  
  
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
          <a href="admin-avisos.php">Avisos e comunicados</a>
          <a href="listarUtilizadores.php" class="ativo">Utilizadores</a>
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
        <h1>Utilizadores</h1>
      </div>
      <a class="botao" href="cadastrarUtilizador.php">
        <i class="ph ph-plus" aria-hidden="true"></i>
        Registar utilizadores
      </a>
    </div>

    <div class="tabela-caixa">
      <table class="tabela">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>N.º do BI</th>
            <th>E-mail</th>
            <th>Telefone</th>
            <th>Estado</th>
            <th>Perfil</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($utilizadores as $utilizador) { ?>
            <tr>
              <td><strong><?= $utilizador->getIdUtilizador() ?></strong></td>
              <td><?= $utilizador->getNome() ?></td>
              <td><?= $utilizador->getNr_bi() ?></td>
              <td><?= $utilizador->getEmail() ?></td>
              <td><?= $utilizador->getTelefone() ?></td>
              <td><span class="estado"><?= $utilizador->getEstado() ?></span></td>
              <td><?= $utilizador->getPerfil() ?></td>
              <td>
                <div class="acoes">
                  <a href="listarUtilizadores.php?remover=<?= $utilizador->getIdUtilizador() ?>"
                    onclick="return confirm('Tem a certeza que deseja remover este utilizador?');"
                    class="acao acao--remover" aria-label="Remover utilizador">
                    <i class="ph ph-trash"></i>
                  </a>
                </div>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </main>
</body>

</html>

