  <?php
include_once(__DIR__ . "/../back-end/Controller/utilizadorController.php");

$mensagem = "";
if (isset($_GET['criada'])) {
  $mensagem = "Conta criada com sucesso";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  if (
    !isset($_POST['email'], $_POST['senha'])
    || trim($_POST['email']) === ""
    || trim($_POST['senha']) === ""
  ) {
    $mensagem = "Preencha todos os campos";
  } else {
    $mensagem = login($_POST['email'], $_POST['senha']);
  }
}
?>
<!doctype html>
<html lang="pt">
  <head>
  <link rel="stylesheet" href="css/login.css" />
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Iniciar sessão | Kaya Hina</title>
    
    
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
  </head>
  <body>
    <main class="autenticacao">
      <section>
        <div class="abas">
          <a href="criar-conta.php">Criar conta</a
          ><a href="login.php" class="ativo">Iniciar sessão</a>
        </div>
        <div>
          <br>
          <br>
          <br>
          <br>
          <br>
          <br>
          <br>
        </div>
        <form class="formulario" action="login.php" method="post">
          <h1>Iniciar sessão</h1>
          <?php if ($mensagem !== ""): ?>
            <p role="alert"><?= htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8") ?></p>
          <?php endif; ?>
          <label for="email">E-mail</label
          ><input class="entrada" id="email" name="email" type="email" required />
          <label for="senha">Palavra-passe</label
          ><input class="entrada" id="senha" name="senha" type="password" required />
          <div class="formulario__acoes">
            <a class="botao botao--claro" href="landingpage.php">Voltar</a>
            <button class="botao" type="submit">Iniciar sessão</button>
          </div>
        </form>
      </section>
      <aside class="boas-vindas">
        <img src="assets/img/logo.png" alt="Kaya Hina" />
        <h2>Bem-vindo ao Kaya Hina!</h2>
        <p>
          Aceda à sua conta e desfrute de uma experiência simples e cómoda na
          gestão da sua residência. Consulte os seus pagamentos, facturas,
          comunicados e outros serviços do condomínio.<br />Entre na sua conta e
          tenha tudo à sua disposição!
        </p>
      </aside>
    </main>
  </body>
</html>

