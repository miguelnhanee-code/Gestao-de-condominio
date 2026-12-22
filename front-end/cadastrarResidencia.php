  <?php

  include_once(__DIR__ . "/../back-end/Controller/residenciaController.php");


  if (isset($_POST['gravar'])) {
    if (!empty($_POST['tipologia']) && !empty($_POST['valor-mensal']) && !empty($_POST['numero-contador'])) {
      $foto = guardarImagem("imagem-principal");
      $valorMensal = str_replace(",", ".", str_replace(".", "", $_POST['valor-mensal']));

      $residencia = new Residencia(null, $_POST['tipologia'], $_POST['descricao'], $valorMensal, $_POST['numero-contador'], $foto, "Disponível");
      criacaoResidencia($residencia);

      $idResidencia = ultimoIdResidencia();
      if ($idResidencia > 0) {
        for ($i = 1; $i <= 3; $i++) {
          $caminho = guardarImagem("imagem-extra-$i");
          if ($caminho !== "") {
            criacaoImagemResidencia($idResidencia, $caminho, $i);
          }
        }
      }
    }
  }

  ?>

  <!DOCTYPE html>
  <html lang="pt">

  <head>
    <link rel="stylesheet" href="css/cadastrarResidencia.css" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registar residência | Kaya Hina</title>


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

    <main class="contentor cadastro-residencia">
      <div class="cadastro-residencia__cabecalho">
        <div>
          <p class="subtitulo-pagina">Gestão administrativa</p>
          <h1 class="cadastro-residencia__titulo">Registar residência</h1>
        </div>
        <a class="botao botao--claro" href="listarResidencias.php">
          <i class="ph ph-list-bullets" aria-hidden="true"></i>
          Visualizar residências
        </a>
      </div>

      <form class="cadastro-residencia__grade" action="#" method="post" enctype="multipart/form-data">
        <section class="cadastro-cartao" aria-labelledby="titulo-imagens">
          <h2 class="cadastro-cartao__titulo" id="titulo-imagens">Imagens da residência</h2>

          <label class="area-imagem area-imagem--principal" data-upload>
            <input type="file" name="imagem-principal" accept="image/*">
            <i class="ph ph-image" aria-hidden="true"></i>
            <strong data-upload-label>+ Adicionar imagem principal</strong>
          </label>

          <div class="outras-imagens">
            <h3>+ Adicionar outras imagens</h3>
            <div class="outras-imagens__grade">
              <label class="area-imagem area-imagem--pequena" data-upload>
                <input type="file" name="imagem-extra-1" accept="image/*">
                <i class="ph ph-image" aria-hidden="true"></i>
                <span data-upload-label>Adicionar imagem</span>
              </label>
              <label class="area-imagem area-imagem--pequena" data-upload>
                <input type="file" name="imagem-extra-2" accept="image/*">
                <i class="ph ph-image" aria-hidden="true"></i>
                <span data-upload-label>Adicionar imagem</span>
              </label>
              <label class="area-imagem area-imagem--pequena" data-upload>
                <input type="file" name="imagem-extra-3" accept="image/*">
                <i class="ph ph-image" aria-hidden="true"></i>
                <span data-upload-label>Adicionar imagem</span>
              </label>
            </div>
          </div>
        </section>

        <section class="cadastro-cartao" aria-labelledby="titulo-informacoes">
          <h2 class="cadastro-cartao__titulo" id="titulo-informacoes">Informações da residência</h2>

          <div class="campo-grupo">
            <label for="tipologia">Tipologia</label>
            <input class="campo residencia-campo" id="tipologia" name="tipologia" type="text"
              placeholder="Ex: T2, T3, Vivenda, Apartamento">
          </div>

          <div class="campo-grupo">
            <label for="descricao">Descrição</label>
            <textarea class="campo residencia-campo" id="descricao" name="descricao"
              placeholder="Descrição detalhada da residência..."></textarea>
          </div>

          <div class="campo-grupo campo-grupo--duplo">
            <div>
              <label for="valor-mensal">Valor mensal (MT)</label>
              <input class="campo residencia-campo" id="valor-mensal" name="valor-mensal" type="text"
                placeholder="Ex: 25.000,00">
            </div>
            <div>
              <label for="numero-contador">Número do contador</label>
              <input class="campo residencia-campo" id="numero-contador" name="numero-contador" type="text"
                placeholder="Ex: 4829310">
            </div>
          </div>

          <button class="botao cadastro-residencia__botao" type="submit" name="gravar">Registar residência</button>
        </section>
      </form>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/cadastrar-residencia.js"></script>
  </body>

  </html>