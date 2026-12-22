<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width= <div class=" sobreposicao" id="modal-pagamento">
    <a class="sobreposicao__fechar" href="#" aria-label="Fechar modal"></a>
    <link rel="stylesheet" href="css/novoPagamentoEnergia.css" />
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
    <title>Document</title>
</head>

<body>

</body>

</html>
