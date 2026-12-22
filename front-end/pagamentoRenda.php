<?php

include_once(__DIR__ . "/../back-end/Controller/pagamentoController.php");
include_once(__DIR__ . "/../back-end/Controller/utilizadorController.php");
include_once(__DIR__ . "/../back-end/Controller/residenciaController.php");
include_once(__DIR__ . "/../back-end/Controller/arrendamentoController.php");

if (isset($_GET['cancelar'])) {
    unset($_SESSION['idResidenciaSelecionada']);
    header("Location: landingpage.php");
    exit;
}

if (!$sessao->esta_logado() || !isset($_SESSION['perfil']) || $_SESSION['perfil'] !== 'Residente') {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['idResidenciaSelecionada']) || (int) $_SESSION['idResidenciaSelecionada'] < 1) {
    header("Location: landingpage.php");
    exit;
}

if (verificarArrendamento($sessao->idUtilizador)) {
    unset($_SESSION['idResidenciaSelecionada']);
    header("Location: residente-inicio.php");
    exit;
}

$idResidencia = (int) $_SESSION['idResidenciaSelecionada'];
$residencia = encontraResidencia($idResidencia);
if (!$residencia) {
    unset($_SESSION['idResidenciaSelecionada']);
    header("Location: landingpage.php");
    exit;
}

$nomeResponsavel = '';
if (isset($_SESSION['nome'])) {
    $nomeResponsavel = $_SESSION['nome'];
}

$mensagemPagamento = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gravar'])) {
    $camposPreenchidos = isset($_POST['valor-pagamento'], $_POST['metodo-pagamento'], $_POST['telefone']);
    if (!$camposPreenchidos) {
        $mensagemPagamento = 'Preencha todos os campos do pagamento.';
    } else {
        $metodosPermitidos = array('mpesa', 'emola', 'mkesh');
        $metodo = trim($_POST['metodo-pagamento']);
        $telefone = trim($_POST['telefone']);
        $valor = trim($_POST['valor-pagamento']);
        $valorEsperado = (float) $residencia->getValorMensal();

        if (!in_array($metodo, $metodosPermitidos, true) || $telefone === '' || !is_numeric($valor) || (float) $valor <= 0) {
            $mensagemPagamento = 'Verifique os dados do pagamento e tente novamente.';
        } elseif (round((float) $valor, 2) !== round($valorEsperado, 2)) {
            $mensagemPagamento = 'O valor deve corresponder à renda mensal desta residência.';
        } elseif (!$conexao || !mysqli_begin_transaction($conexao)) {
            if ($conexao) {
                error_log('Não foi possível iniciar a transação do pagamento: ' . mysqli_error($conexao));
            }
            $mensagemPagamento = 'Não foi possível processar o pagamento. Tente novamente.';
        } else {
            $pagamento = new Pagamento(
                null,
                null,
                $metodo,
                $valor,
                date('Y-m-d'),
                'Pago',
                $telefone,
                null,
                null
            );
            $arrendamento = new Arrendamento(
                null,
                (int) $sessao->idUtilizador,
                $idResidencia,
                date('Y-m-d'),
                'Ativo'
            );

            if (criacaoPagamento($pagamento) && criacaoArrendamento($arrendamento) && mysqli_commit($conexao)) {
                unset($_SESSION['idResidenciaSelecionada']);
                echo '<script>alert("Pagamento efectuado com sucesso"); window.location.href = "residente-inicio.php";</script>';
                exit;
            }

            mysqli_rollback($conexao);
            $mensagemPagamento = 'Não foi possível concluir o pagamento e associar a residência. Tente novamente.';
        }
    }
}

function escaparPagamentoRenda($valor)
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Efectuar Pagamento da Renda | Kaya wa Hina</title>
    <link rel="stylesheet" href="css/residente-pagamentos.css">
    <link rel="stylesheet" href="css/pagamento.css">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body>
    <main class="contentor pagina-pagamento">
        <header class="cabecalho-pagina cabecalho-pagamento">
            <div>
                <h1 class="titulo-pagina">EFECTUAR PAGAMENTO</h1>
            </div>
            <div class="acoes-cabecalho-pagamento">
                <a href="pagamentoRenda.php?cancelar=1">Voltar</a>
            </div>
        </header>

        <div class="pagamento-grelha">
            <section class="cartao cartao-resumo">
                <div class="cartao-titulo">
                    <h2 id="titulo-resumo">RESUMO DO ARRENDAMENTO</h2>
                </div>

                <div class="resumo-detalhes">
                    <div class="resumo-linha">
                        <p class="resumo-rotulo">Residência</p>
                        <p class="resumo-valor"><?= escaparPagamentoRenda($residencia->getTipologia()) ?> · Residência <?= escaparPagamentoRenda($idResidencia) ?></p>
                        <br>
                    </div>
                    <div class="resumo-linha">
                        <p class="resumo-rotulo">Responsável / Arrendatário</p>
                        <p class="resumo-valor"><?= escaparPagamentoRenda($nomeResponsavel) ?></p>
                        <br>
                    </div>
                </div>
                <div>
                    <p> Taxa Mensal</p>
                    <p><?= number_format((float) $residencia->getValorMensal(), 2, ',', '.') ?> <small>MT</small></p>
                </div>
            </section>

            <section class="cartao cartao-formulario" aria-labelledby="titulo-formulario">
                <h2 id="titulo-formulario">DADOS DO PAGAMENTO</h2>
                <?php if ($mensagemPagamento !== '') { ?>
                    <p role="alert"><?= escaparPagamentoRenda($mensagemPagamento) ?></p>
                <?php } ?>
                <form method="post">
                    <!-- CORRECÇÃO: envia o idFactura no POST -->
                    <input type="hidden" name="idFactura" value="<?= (int) ($_GET['idFactura'] ?? 0) ?>">

                    <div class="campo-grupo">
                        <label for="valor-pagamento">VALOR DO PAGAMENTO (MT) </label>
                        <input class="campo" id="valor-pagamento" name="valor-pagamento" type="number" min="0.01" step="0.01"
                            value="<?= number_format((float) $residencia->getValorMensal(), 2, '.', '') ?>" required>
                    </div>

                    <div class="campo-grupo">
                        <label for="metodo-pagamento">MÉTODO DE PAGAMENTO </label>
                        <select class="campo" id="metodo-pagamento" name="metodo-pagamento" required>
                            <option value="">Seleccione um método de pagamento</option>
                            <option value="mpesa">M-Pesa</option>
                            <option value="emola">e-Mola</option>
                            <option value="mkesh">mKesh</option>
                        </select>
                    </div>

                    <div class="campo-grupo">
                        <label for="telefone">NÚMERO DE TELEFONE </label>
                        <input class="campo" id="telefone" name="telefone" type="tel" autocomplete="tel"
                            placeholder="Ex: +258 84 123 4567" required>
                    </div>
                    <div class="acoes-formulario">
                        <button class="botao" type="submit" name="gravar">EFECTUAR PAGAMENTO</button>
                        <a class="botao" href="pagamentoRenda.php?cancelar=1">Cancelar</a>
                    </div>
                </form>

            </section>
        </div>
        <section>
            <a class="link-termos" href="termosAcordos.php" >Ler termos e acordos</a>

            <label class="termos-declaracao" for="confirmar-termos">
                <input id="confirmar-termos" type="checkbox" required>
                <span>Declaro que li e compreendi o conteúdo deste documento e concordo com os termos e condições apresentados.</span>
            </label>
        </section>

    </main>
</body>

</html>