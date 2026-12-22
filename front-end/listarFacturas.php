<!DOCTYPE html>
<html lang="pt">
<head>
  <link rel="stylesheet" href="css/listarFacturas.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Facturas | Kaya Hina</title>
  
  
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
          <a href="listarFacturas.php" class="ativo">Facturas</a>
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
        <h1>Facturas</h1>
      </div>
    </div>

    <div class="tabela-caixa">
      <table class="tabela">
        <thead>
          <tr>
            <th>Valor</th>
            <th>Estado</th>
            <th>Mês de referência</th>
            <th>Tipo</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>50.000 MT</td>
            <td><span class="estado">Paga</span></td>
            <td>Junho 2026</td>
            <td>Renda</td>
          </tr>
          <tr>
            <td>4.500 MT</td>
            <td><span class="estado">Pendente</span></td>
            <td>Junho 2026</td>
            <td>Água</td>
          </tr>
          <tr>
            <td>50.000 MT</td>
            <td><span class="estado">Pendente</span></td>
            <td>Maio 2026</td>
            <td>Renda</td>
          </tr>
          <tr>
            <td>3.800 MT</td>
            <td><span class="estado">Paga</span></td>
            <td>Maio 2026</td>
            <td>Água</td>
          </tr>
          <tr>
            <td>50.000 MT</td>
            <td><span class="estado">Paga</span></td>
            <td>Abril 2026</td>
            <td>Renda</td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>

