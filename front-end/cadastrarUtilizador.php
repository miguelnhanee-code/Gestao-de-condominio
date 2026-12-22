<?php

include_once(__DIR__ . "/../back-end/Controller/utilizadorController.php");

if (isset($_POST['gravar'])) {
  if (
    !empty($_POST['nome'])
    && !empty($_POST['senha'])
    && !empty($_POST['nr-bi'])
    && !empty($_POST['email'])
    && !empty($_POST['telefone'])
    && !empty($_POST['estado'])
    && !empty($_POST['perfil'])
  ) {
    $utilizador = new Utilizador(
      null,
      $_POST['nome'],
      $_POST['senha'],
      $_POST['nr-bi'],
      $_POST['email'],
      $_POST['telefone'],
      $_POST['estado'],
      $_POST['perfil']
    );

    criacaoUtilizador($utilizador);
  }
}

?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/cadastrarUtilizador.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registar utilizador | Kaya Hina</title>
  
  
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
          <a href="listarUtilizadores.php">Utilizadores</a>
          <a href="logout.php">Sair</a>
        </nav>
      </div>
      <div class="utilizador"><strong>Gil Tembe</strong>Administrador</div>
    </div>
  </header>

  <main class="contentor cadastro-residencia">
    <div class="cadastro-residencia__cabecalho">
      <div>
        <p class="subtitulo-pagina">Gestão administrativa</p>
        <h1 class="cadastro-residencia__titulo">Registar utilizador</h1>
      </div>
      <a class="botao botao--claro" href="listarUtilizadores.php">
        <i class="ph ph-list-bullets" aria-hidden="true"></i>
        Visualizar Utilizadores
      </a>
    </div>

    <form class="cadastro-residencia__grade" action="cadastrarUtilizador.php" method="post">
      <section class="cadastro-cartao" aria-labelledby="titulo-dados-pessoais">
        <h2 class="cadastro-cartao__titulo" id="titulo-dados-pessoais">Dados pessoais</h2>

        <div class="campo-grupo">
          <label for="nome">Nome</label>
          <input class="campo residencia-campo" id="nome" name="nome" type="text"
            placeholder="Nome completo" required>
        </div>

        <div class="campo-grupo">
          <label for="nr-bi">Número do BI</label>
          <input class="campo residencia-campo" id="nr-bi" name="nr-bi" type="text"
            placeholder="Ex: 110000000000A" required>
        </div>

        <div class="campo-grupo">
          <label for="email">E-mail</label>
          <input class="campo residencia-campo" id="email" name="email" type="email"
            placeholder="exemplo@email.com" required>
        </div>

        <div class="campo-grupo">
          <label for="telefone">Telefone</label>
          <input class="campo residencia-campo" id="telefone" name="telefone" type="tel"
            placeholder="Ex: +258 84 000 0000" required>
        </div>
      </section>

      <section class="cadastro-cartao" aria-labelledby="titulo-acesso-perfil">
        <h2 class="cadastro-cartao__titulo" id="titulo-acesso-perfil">Acesso e perfil</h2>

        <div class="campo-grupo">
          <label for="senha">Palavra-passe</label>
          <input class="campo residencia-campo" id="senha" name="senha" type="password"
            placeholder="Digite uma palavra-passe" required>
        </div>

        <div class="campo-grupo">
          <label for="estado">Estado</label>
          <select class="campo residencia-campo" id="estado" name="estado" required>
            <option value="" selected disabled>Selecione o estado</option>
            <option value="Ativo">Ativo</option>
            <option value="Inativo">Inativo</option>
          </select>
        </div>

        <div class="campo-grupo">
          <label for="perfil">Perfil</label>
          <select class="campo residencia-campo " id="perfil" name="perfil" required>
            <option value="" selected disabled>Selecione o perfil</option>
            <option value="Residente">Residente</option>
            <option value="Administrador">Administrador</option>
            <option value="Tecnico">Tecnico</option>
          </select>
        </div>

        <button class="botao cadastro-residencia__botao" type="submit" name="gravar">
          Registar utilizador
        </button>
      </section>
    </form>
  </main>
</body>

</html>

