<?php

session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once(__DIR__ . "/../back-end/api/basic.php");
require_once(__DIR__ . "/../back-end/Controller/autenticacaoController.php");

$autenticacao = new AutenticacaoController();
$resposta = json_decode($autenticacao->sair(), true);

if (!is_array($resposta) || !isset($resposta['id']) || (int) $resposta['id'] !== 1) {
    http_response_code(500);
    exit('Não foi possível terminar a sessão.');
}

header("Location: login.html");
exit;
