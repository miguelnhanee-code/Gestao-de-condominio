<?php
include_once(__DIR__ . "/../back-end/Controller/residenciaController.php");
$residencias = listarResidencia();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kaya Hina – A tranquilidade tem endereço</title>
  <meta name="description" content="Kaya Hina: condomínio residencial concebido para proporcionar conforto, segurança e tranquilidade.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Mrs+Saint+Delafield&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/light/style.css">

 <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- navbar -->
  <header class="navbar">
    <nav class="navbar__inner" aria-label="Navegação principal">
      <a class="navbar__logo" href="#inicio">
        <img src="assets/img/logo-landing.png" alt="Kaya Hina">
      </a>
      <ul class="navbar__links">
        <li><a href="#inicio">Início</a></li>
        <li><a href="#sobre">Sobre nós</a></li>
        <li><a href="#arrendar">Arrendar</a></li>
        <li><a href="#contactos">Contactos</a></li>
        <li><a href="login.php">Iniciar sessão</a></li>
      </ul>
    </nav>
  </header>

  <main>
    
    <section class="hero" id="inicio">
      <img class="hero__image" src="assets/img/hero-landing.jpg" alt="Residência moderna do condomínio Kaya Hina">
      <div class="hero__content">
        <h1 class="hero__title">Kaya wa Hina</h1>
        <p class="hero__slogan">A tranquilidade tem endereço</p>
      </div>
    </section>

    <!-- SOBRE NÓS -->
    <section class="about" id="sobre">
      <div class="about__text">
        <h2 class="about__title">Kaya wa Hina</h2>
        <p>O Kaya Hina é um condomínio residencial concebido para proporcionar uma experiência de habitação confortável, segura e tranquila. O nosso compromisso é oferecer um espaço onde cada residente possa desfrutar de privacidade, bem-estar e qualidade de vida.</p>
        <p>Mais do que disponibilizar residências, procuramos criar um ambiente acolhedor, organizado e harmonioso, pensado para responder às necessidades de quem procura um lugar especial para viver. Valorizamos o conforto, a segurança e a satisfação dos nossos residentes, trabalhando continuamente para proporcionar uma experiência de habitação agradável.</p>
        <span class="about__line" aria-hidden="true"></span>
      </div>
    </section>

    <!-- ARRENDAR -->
    <section class="rent" id="arrendar">
      <div class="filter" role="group" aria-label="Filtrar residências">
        <span class="filter__label">
          <img src="assets/img/logo-landing.png" alt="">
          <span>Filtrar</span>
        </span>
        <button class="filter__option" type="button">Tipo 1</button>
        <button class="filter__option" type="button">Tipo2</button>
        <button class="filter__option" type="button">Tipo3</button>
        <button class="filter__option" type="button">Tipo4</button>
      </div>

      <div class="carousel" aria-label="Residências disponíveis para arrendar">
        <div class="carousel__track">

          <?php foreach ($residencias as $residencia): ?>
              <?php
              $foto = $residencia->getFoto() ?: "assets/img/casa-capa.jpg";
              $valor = htmlspecialchars($residencia->getValorMensal(), ENT_QUOTES, "UTF-8");
              $estado = htmlspecialchars($residencia->getEstado(), ENT_QUOTES, "UTF-8");
              ?>
              <article class="card">
                <img class="card__image" src="<?= htmlspecialchars($foto, ENT_QUOTES, "UTF-8") ?>" alt="Residência">
                <div class="card__info">
                  <p class="card__price"><?= $valor ?> MZN</p>
                  <ul class="card__features">
                    <li><i class="ph-light ph-info" aria-hidden="true"></i><span><?= $estado ?></span></li>
                  </ul>
                  <a class="card__button" href="casa.php?id=<?= (int) $residencia->getIdResidencia() ?>">Ver detalhes</a>
                </div>
              </article>
          <?php endforeach; ?>

        </div>
      </div>
    </section>
  </main>

  <!-- RODAPe / CONTACTOS -->
  <footer class="footer" id="contactos">
    <div class="footer__grid">
      <div class="footer__brand">
        <img class="footer__logo" src="assets/img/logo-landing.png" alt="Kaya Hina">
        <p>A tranquilidade tem endereço: descubra o conforto, a segurança e a qualidade de vida que merece, num espaço pensado para si e para a sua família.</p>
      </div>

      <nav class="footer__nav" aria-label="Rodapé">
        <a href="#inicio">Início</a>
        <a href="#sobre">Sobre nós</a>
        <a href="#arrendar">Arrendar uma residência</a>
        <a href="#contactos">Contactos</a>
        <a href="criar-conta.php">Criar conta</a>
        <a href="login.php">Iniciar sessão</a>


      </nav>

      <ul class="footer__contacts">
        <li><i class="ph-light ph-whatsapp-logo" aria-hidden="true"></i><a href="https://wa.me/258843667407">+258 843667407</a></li>
        <li><i class="ph-light ph-envelope-simple" aria-hidden="true"></i><a href="mailto:kayahima@gmail.com">kayahima@gmail.com</a></li>
        <li><i class="ph-light ph-phone-call" aria-hidden="true"></i><a href="tel:+258843667407">+258 843667407</a></li>
      </ul>
    </div>
    <hr class="footer__divider">
  </footer>

</body>
</html>
