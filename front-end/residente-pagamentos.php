<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/residente-pagamentos.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pagamentos | Kaya Hina</title>
  
  
  <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body>
  <header class="cabecalho">
    <div class="contentor">
      <div class="cabecalho__linha">
        <nav class="menu"><a class="cabecalho__logo" href="#"><img src="assets/img/logo.png" alt="Kaya Hina"></a><a href="residente-inicio.php">Início</a><a
            href="residente-pagamentos.php" class="ativo">Pagamentos</a><a
            href="pedido-de-manutencao.php">Solicitar manutenção</a><a href="mensagens.php">Mensagens</a><a
            href="residente-consumo-energia.php">Consumo de energia</a><a href="logout.php">Sair</a></nav>
        <div class="utilizador"><strong>Miguel Nhane</strong>Residente</div>
      </div>

    </div>
  </header>
  <main class="contentor">
    <div class="cabecalho-pagina">
      <h1 class="titulo-pagina">Pagamentos</h1>
      <a class="botao" href="#modal-pagamento">
        <i class="ph ph-plus" aria-hidden="true"></i>
        Efetuar pagamento
      </a>
    </div>
    <div class="ferramentas"><label class="sr-only" for="pesquisa">Pesquisar</label><input id="pesquisa" class="campo campo--pesquisa" type="search"
        placeholder="Adicione o conteúdo que deseja pesquisar"><a class="botao botao--pequeno"
        href="#">Filtrar pagamentos<br>de renda</a><a class="botao botao--pequeno" href="#">Filtrar pagamentos<br>de
        água</a></div>
    <div class="tabela-caixa">
      <table class="tabela tabela--compacta">
        <thead>
          <tr>
            <th>ID</th>
            <th>Data pagamento</th>
            <th>Medodo de pagamnto</th>
            <th>Mes referente</th>
            <th>Valor</th>
            <th>Estado</th>
            <th>Tipo</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>20/04/2026</td>
            <td>MPESA</td>
            <td>Junho</td>
            <td>50000</td>
            <td>Pago</td>
            <td>Renda</td>
            <td><a class="botao botao--pequeno" href="#">Visualizar<br>recibo</a></td>
          </tr>
          <tr>
            <td>1</td>
            <td>20/04/2026</td>
            <td>MPESA</td>
            <td>Junho</td>
            <td>50000</td>
            <td>Pendente</td>
            <td>Água</td>
            <td><a class="botao botao--pequeno" href="#">Visualizar<br>recibo</a></td>
          </tr>
          <tr>
            <td>1</td>
            <td>20/04/2026</td>
            <td>MPESA</td>
            <td>Junho</td>
            <td>50000</td>
            <td>Pendente</td>
            <td>Renda</td>
            <td><a class="botao botao--pequeno" href="#">Visualizar<br>recibo</a></td>
          </tr>
          <tr>
            <td>1</td>
            <td>20/04/2026</td>
            <td>MPESA</td>
            <td>Junho</td>
            <td>50000</td>
            <td>Pago</td>
            <td>Renda</td>
            <td><a class="botao botao--pequeno" href="#">Visualizar<br>recibo</a></td>
          </tr>
          <tr>
            <td>1</td>
            <td>20/04/2026</td>
            <td>MPESA</td>
            <td>Junho</td>
            <td>50000</td>
            <td>Pago</td>
            <td>Água</td>
            <td><a class="botao botao--pequeno" href="#">Visualizar<br>recibo</a></td>
          </tr>
          <tr>
            <td>1</td>
            <td>20/04/2026</td>
            <td>MPESA</td>
            <td>Junho</td>
            <td>50000</td>
            <td>Pago</td>
            <td>Água</td>
            <td><a class="botao botao--pequeno" href="#">Visualizar<br>recibo</a></td>
          </tr>
          <tr>
            <td>1</td>
            <td>20/04/2026</td>
            <td>MPESA</td>
            <td>Junho</td>
            <td>50000</td>
            <td>Pago</td>
            <td>Renda</td>
            <td><a class="botao botao--pequeno" href="#">Visualizar<br>recibo</a></td>
          </tr>
          <tr>
            <td>1</td>
            <td>20/04/2026</td>
            <td>MPESA</td>
            <td>Junho</td>
            <td>50000</td>
            <td>Pago</td>
            <td>Água</td>
            <td><a class="botao botao--pequeno" href="#">Visualizar<br>recibo</a></td>
          </tr>
          <tr>
            <td>1</td>
            <td>20/04/2026</td>
            <td>MPESA</td>
            <td>Junho</td>
            <td>50000</td>
            <td>Pago</td>
            <td>Água</td>
            <td><a class="botao botao--pequeno" href="#">Visualizar<br>recibo</a></td>
          </tr>
          <tr>
            <td>1</td>
            <td>20/04/2026</td>
            <td>MPESA</td>
            <td>Junho</td>
            <td>50000</td>
            <td>Pago</td>
            <td>Renda</td>
            <td><a class="botao botao--pequeno" href="#">Visualizar<br>recibo</a></td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>

  <div class="sobreposicao" id="modal-pagamento">
    <a class="sobreposicao__fechar" href="#" aria-label="Fechar modal"></a>
    <form class="modal pagamento-formulario" action="#" method="post">
      <a class="modal__fechar" href="#" aria-label="Fechar modal">&times;</a>
      <h2 class="modal__titulo">Efetuar pagamento</h2>
      <div class="pagamento-formulario__grade">
        <div class="pagamento-formulario__campo">
          <label for="metodo-pagamento">Método de pagamento</label>
          <select class="campo" id="metodo-pagamento" name="metodo-pagamento">
            <option value="" selected disabled>Selecione o método</option>
            <option>MPESA</option>
            <option>Emola</option>
            <option>Transferência bancária</option>
          </select>
        </div>
        <div class="pagamento-formulario__campo">
          <label for="valor-pagamento">Valor (MT)</label>
          <input class="campo" id="valor-pagamento" name="valor-pagamento" type="text"
            placeholder="Ex: 50.000,00">
        </div>
        <div class="pagamento-formulario__campo">
          <label for="tipo-pagamento">Tipo</label>
          <select class="campo" id="tipo-pagamento" name="tipo-pagamento">
            <option value="" selected disabled>Selecione o tipo</option>
            <option>Água</option>
            <option>Renda</option>
          </select>
        </div>
      </div>
      <div class="modal__acoes">
        <button class="botao pagamento-formulario__botao" type="submit">Efetuar pagamento</button>
        <a class="botao botao--claro" href="#">Cancelar</a>
      </div>
    </form>
  </div>
</body>

</html>
