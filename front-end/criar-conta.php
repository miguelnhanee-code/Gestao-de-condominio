<?php
include_once(__DIR__ . "/../back-end/Controller/utilizadorController.php");

$mensagem = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $campos = ["nome", "apelido", "email", "telefone", "senha"];
  $camposPreenchidos = true;

  foreach ($campos as $campo) {
    if (!isset($_POST[$campo]) || trim($_POST[$campo]) === "") {
      $camposPreenchidos = false;
      break;
    }
  }

  if (!$camposPreenchidos) {
    $mensagem = "Preencha todos os campos";
  } else {
    $nome = trim($_POST['nome'] . " " . $_POST['apelido']);
    $utilizador = new Utilizador(
      null,
      $nome,
      $_POST['senha'],
      "",
      $_POST['email'],
      $_POST['telefone'],
      "Ativo",
      "Residente"
    );

    $resultado = criacaoContaResidente($utilizador);
    $mensagem = $resultado['mensagem'];

    if ($resultado['sucesso']) {
      login($_POST['email'], $_POST['senha']);
    }
  }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <link rel="stylesheet" href="css/criar-conta.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Criar conta | Kaya Hina</title>
  
  
  <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body>
  <main class="autenticacao">
    <section>
      <div class="abas"><a href="criar-conta.php" class="ativo">Criar conta</a><a href="login.php">Iniciar sessão</a></div>
      <form class="formulario" action="criar-conta.php" method="post">
        <h1>Criar conta</h1>
        <?php if ($mensagem !== ""): ?>
          <p role="alert"><?= htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8") ?></p>
        <?php endif; ?>
        <div class="formulario__duplo"><div><label for="nome">Nome</label><input class="entrada" id="nome" name="nome" type="text" required></div><div><label for="apelido">Apelido</label><input class="entrada" id="apelido" name="apelido" type="text" required></div></div>
        <label for="email">E-mail</label><input class="entrada" id="email" name="email" type="email" required>
        <label for="telefone">Telefone</label><input class="entrada" id="telefone" name="telefone" type="tel" required>
        <label for="senha">Palavra-passe</label><input class="entrada" id="senha" name="senha" type="password" required>
        <div class="formulario__acoes">
          <a class="botao botao--claro" href="landingpage.php">Voltar</a>
          <button class="botao" type="submit">Criar conta</button>
        </div>
      </form>
    </section>
    <aside class="boas-vindas"><img src="assets/img/logo.png" alt="Kaya Hina"><h2>Bem-vindo ao Kaya Hina!</h2><p>Registe-se para começar a utilizar os serviços do condomínio. Com a sua conta, poderá acompanhar os seus arrendamentos, pagamentos, facturas e comunicar-se com a administração.<br>Preencha os dados abaixo para criar a sua conta.</p></aside>
  </main>
</body>
</html>

