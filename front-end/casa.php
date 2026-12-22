<?php

include_once(__DIR__ . "/../back-end/Controller/residenciaController.php");
include_once(__DIR__ . "/../back-end/Controller/utilizadorController.php");
include_once(__DIR__ . "/../back-end/Controller/arrendamentoController.php");

// Obter o ID da residência
if (isset($_GET['id'])) {
  $idResidencia = (int) $_GET['id'];
} else if (isset($_GET['arrendar'])) {
  $idResidencia = (int) $_GET['arrendar'];
} else {
  $idResidencia = 0;
}

// Procurar a residência
if ($idResidencia > 0) {
  $residencia = encontraResidencia($idResidencia);
} else {
  $residencia = null;
}

if (!$residencia) {
  header("Location: landingpage.php");
  exit;
}

// Iniciar o processo de arrendamento
if (isset($_GET['arrendar'])) {
  $_SESSION['idResidenciaSelecionada'] = $idResidencia;
  header("Location: login.php");
  exit;
}

// Obter os dados da residência
$imagens = listarImagensResidencia($idResidencia);

$tipologia = htmlspecialchars($residencia->getTipologia(), ENT_QUOTES, "UTF-8");
$descricao = htmlspecialchars($residencia->getDescricao(), ENT_QUOTES, "UTF-8");
$valor = htmlspecialchars($residencia->getValorMensal(), ENT_QUOTES, "UTF-8");
$contador = htmlspecialchars($residencia->getContadorAgua(), ENT_QUOTES, "UTF-8");
$estado = htmlspecialchars($residencia->getEstado(), ENT_QUOTES, "UTF-8");

if ($residencia->getFoto()) {
  $foto = $residencia->getFoto();
} else {
  $foto = "assets/img/casa-capa.jpg";
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/casa.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mais detahes | Kaya wa Hina</title>


  <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body>
  <main class="casa">
    <div class="contentor">
      <a class="botao casa__voltar" href="landingpage.php">Voltar</a>
      <div class="casa__cabecalho"><img src="assets/img/logo.png" alt="Kaya Hina">
        <div>
          <h1 class="casa__nome"><?= $tipologia ?></h1>
          <p class="casa__preco"><?= $valor ?> MZN</p>
          <!-- btn arrendar  -->
        </div> <a class="botao casa__arrendar" href="?arrendar=<?= $idResidencia ?>"> Arrendar </a>
      </div>
      <img class="casa__principal" src="<?= htmlspecialchars($foto, ENT_QUOTES, "UTF-8") ?>" alt="<?= $tipologia ?>">
      <ul class="caracteristicas">
        <li class="caracteristica"><i class="ph ph-coins"></i><span>Preço<b><?= $valor ?> MZN</b></span></li>
        <li class="caracteristica"><i class="ph ph-info"></i><span>Estado<b><?= $estado ?></b></span></li>
        <li class="caracteristica"><i class="ph ph-house"></i><span>Tipologia<b><?= $tipologia ?></b></span></li>
      </ul>
      <section class="casa__sobre">
        <h2>Sobre esta residência</h2>
        <p><?= $descricao ?></p>
        <ul class="comodidades">
          <li>Piscina</li>
          <li>Segurança 24h</li>
          <li>Jardim</li>
          <li>Cozinha equipada</li>
          <li>Ar condicionado</li>
        </ul>
      </section>
      <section class="galeria">
        <h2>GALERIA</h2>
        <div class="galeria__fotos">
          <?php foreach ($imagens as $imagem): ?>
            <img src="<?= htmlspecialchars($imagem, ENT_QUOTES, "UTF-8") ?>" alt="<?= $tipologia ?>">
          <?php endforeach; ?>
        </div>
      </section>
    </div>
  </main>
  <footer class="rodape">
    <div class="contentor">
      <div class="rodape__grelha">
        <div><img class="rodape__logo" src="assets/img/logo.png" alt="Kaya Hina">
          <p class="rodape__slogan">A tranquilidade tem endereço. Descubra o conforto, a segurança e a qualidade de vida que merece, num espaço pensado para si e para a sua família.</p>
        </div>
        <nav class="rodape__links"><a href="landingpage.php">Início</a><a href="landingpage.php#sobre">Sobre nós</a><a href="landingpage.php#casas">Arrendar uma residência</a><a href="landingpage.php#contactos">Contactos</a></nav>
        <ul class="rodape__contactos" id="contactos">
          <li><i class="ph ph-whatsapp-logo"></i>+258 843667407</li>
          <li><i class="ph ph-envelope-simple"></i>kayahima@gmail.com</li>
          <li><i class="ph ph-phone-call"></i>+258 843667407</li>
        </ul>
      </div>
      <hr class="rodape__linha">
    </div>
  </footer>
</body>

</html>