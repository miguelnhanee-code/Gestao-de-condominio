<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Não concordo com os termos | Kaya Hina</title>

    <link rel="stylesheet" href="css/residente-pagamentos.css">
    <link rel="stylesheet" href="css/termosAcordos.css">
    <link rel="stylesheet" href="css/naoConcordo.css">
</head>

<body class="termos-pagina">

    <main class="termos-layout pagina-rejeicao">

        <header class="termos-cabecalho">

            <a class="termos-logotipo" href="termosAcordos.php"
                aria-label="Voltar aos termos e acordos">
                <img src="assets/img/logo.png" alt="Condomínio Kaya Hina">
            </a>

            <a href="termosAcordos.php">
                <h1>Termos e acordos do Condomínio Kaya Hina</h1>
            </a>

            <h2 id="titulo-rejeicao">
                Formulário de não concordância
            </h2>

        </header>

        <section class="rejeicao-conteudo"
            aria-labelledby="titulo-rejeicao">

            <form class="rejeicao-formulario"
                action="https://send.webforms.to/wft_zsmds4tfc2na433uixka"
                method="post">

                <div class="rejeicao-campo">

                    <label class="sr-only" for="nome">
                        Nome completo
                    </label>

                    <input id="nome"
                        name="nome"
                        type="text"
                        autocomplete="name"
                        placeholder="DIGITA O SEU NOME"
                        required>

                </div>

                <div class="rejeicao-campo">

                    <label class="sr-only" for="email">
                        E-mail
                    </label>

                    <input id="email"
                        name="_replyto"
                        type="email"
                        autocomplete="email"
                        placeholder="DIGITA O SEU EMAIL"
                        required>

                </div>

                <div class="rejeicao-campo rejeicao-campo--motivo">

                    <label class="sr-only" for="motivo">
                        Motivo da não concordância
                    </label>

                    <textarea id="motivo"
                        name="motivo"
                        placeholder="DESCREVA O MOTIVO PELO QUAL NÃO CONCORDA COM OS TERMOS E ACORDOS."
                        required></textarea>

                </div>

                <div class="rejeicao-acoes">

                    <button type="submit">
                        Enviar
                    </button>

                </div>

            </form>

        </section>

    </main>

</body>

</html>