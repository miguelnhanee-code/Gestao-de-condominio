<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Termos e Acordos | Kaya Hina</title>
    <link rel="stylesheet" href="css/residente-pagamentos.css">
    <link rel="stylesheet" href="css/termosAcordos.css">
</head>

<body class="termos-pagina">
    <main class="termos-layout">
        <header class="termos-cabecalho">
            <a class="termos-logotipo" href="pagamentoRenda.php" aria-label="Voltar ao pagamento da renda">
                <img src="assets/img/logo.png" alt="Condomínio Kaya Hina">
            </a>
            <h1>Termos e acordos do Condomínio Kaya Hina</h1>
            <a class="termos-rejeitar" href="naoConcordo.php">Li e não concordo</a>
        </header>

        <section class="termos-documento" aria-labelledby="titulo-documento">
            <div class="termos-texto" tabindex="0" aria-label="Documento de termos e acordos">
                <h2 id="titulo-documento">Termos e acordos do Condomínio Kaya Hina</h2>
                <!-- <p class="termos-actualizacao"><strong>Última actualização:</strong> 22 de Dezembro de 2026</p> -->
                <p>Seja bem-vindo ao Condomínio Kaya Hina. Este documento apresenta as condições gerais aplicáveis ao arrendamento e à utilização das residências e dos espaços comuns do condomínio. Leia todas as secções antes de indicar a sua decisão.</p>

                <h3>1. Objectivo dos termos e acordos</h3>
                <p>Estes termos orientam a relação entre o residente e a administração do Condomínio Kaya Hina. Ao aceitar, declara que leu e compreendeu as condições aqui apresentadas e que se compromete a respeitá-las durante o período de utilização da residência.</p>

                <h3>2. Processo de arrendamento</h3>
                <p>A residência fica sujeita à disponibilidade e à confirmação do processo de arrendamento. O responsável deve fornecer informações correctas e manter os seus dados de contacto actualizados. A ocupação da residência deve respeitar a tipologia e a finalidade habitacional acordadas com a administração.</p>

                <h3>3. Pagamentos e facturação</h3>
                <p>A renda mensal deve ser paga pelo valor e nos prazos comunicados pela administração. O residente deve confirmar os dados antes de efectuar cada pagamento e conservar o respectivo comprovativo. Qualquer dúvida ou divergência na facturação deve ser comunicada à administração para esclarecimento.</p>

                <h3>4. Direitos dos residentes</h3>
                <p>O residente tem direito a utilizar a residência arrendada e os espaços comuns disponibilizados, nos termos destes acordos. Pode solicitar informações sobre a sua residência e os pagamentos, comunicar problemas e apresentar pedidos à administração pelos canais de atendimento do condomínio.</p>

                <h3>5. Deveres dos residentes</h3>
                <p>O residente deve manter a residência em boas condições, respeitar os outros moradores, cumprir as regras de convivência e comunicar danos ou necessidades de manutenção. É também responsável por fornecer informações verdadeiras, cumprir os pagamentos acordados e garantir que os seus visitantes respeitam as regras do condomínio.</p>

                <h3>6. Residências e espaços comuns</h3>
                <p>As áreas comuns devem ser utilizadas com cuidado, sem impedir o acesso ou o descanso dos demais residentes. Não é permitido danificar equipamentos, deixar resíduos fora dos locais indicados ou realizar actividades que comprometam a segurança, a higiene e o sossego do condomínio.</p>

                <h3>7. Conservação e manutenção</h3>
                <p>Problemas que afectem a segurança ou a conservação da residência devem ser comunicados à administração com a maior brevidade possível. O residente deve facilitar o acesso para intervenções previamente acordadas e não deve realizar alterações permanentes sem autorização.</p>

                <h3>8. Outras condições</h3>
                <p>A administração poderá comunicar actualizações às regras de utilização, respeitando os direitos dos residentes. Situações não previstas neste documento serão analisadas pela administração, tendo em conta a segurança, a boa convivência e a conservação do Condomínio Kaya Hina.</p>
            </div>

            <div class="termos-confirmacao">
                <label class="termos-declaracao" for="confirmar-termos">
                    <input id="confirmar-termos" type="checkbox" required>
                    <span>Declaro que li e compreendi o conteúdo deste documento e concordo com os termos e condições apresentados.</span>
                </label>
                <div class="termos-acoes">
                    <a class="termos-rejeitar" href="naoConcordo.php">Li e não concordo</a>
                    <!-- <button class="termos-aceitar" id="aceitar-termos" type="button" disabled>Li e concordo</button> -->
                    <p class="termos-mensagem" id="mensagem-termos" role="status" aria-live="polite"></p>
                    <a class="termos-continuar" id="continuar-pagamento" href="pagamentoRenda.php" >Continuar para o pagamento</a>
                </div>
            </div>
        </section>
    </main>


</body>

</html>