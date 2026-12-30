<?php

header("Access-Control-Allow-Origin:*");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
date_default_timezone_set('Africa/Maputo');
session_start();

require_once("bd.php");
require_once("basic.php");

// Models
require_once("../Model/utilizador.php");
require_once("../Model/residenciaModel.php");
require_once("../Model/arrendamentoModel.php");
require_once("../Model/facturaModel.php");
require_once("../Model/pagamentoModel.php");
require_once("../Model/dependentesModel.php");
require_once("../Model/solicitarManutencaoModel.php");
require_once("../Model/leituraAguaModel.php");
require_once("../Model/mensagemModel.php");
require_once("../Model/pagamentoEnergiaModel.php");

// Controllers
require_once("../Controller/utilizadorController.php");
require_once("../Controller/residenciaController.php");
require_once("../Controller/arrendamentoController.php");
require_once("../Controller/facturasController.php");
require_once("../Controller/pagamentoController.php");
require_once("../Controller/dependenteController.php");
require_once("../Controller/solicitarManutencaoController.php");
require_once("../Controller/leituraAguaController.php");
require_once("../Controller/mensagemController.php");
require_once("../Controller/pagamentoEnergiaController.php");

$verb = $_SERVER['REQUEST_METHOD'];
$url = $_GET;
$url['funcao'] = $url['funcao'] ?? '';

require_once("../Controller/autenticacaoController.php");

if (isset($url['object'])) {

    switch ($url['object']) {
        case 'utilizador':
            // require_once("../Contoller/utilizadorController.php");
            $controller = new UtilizadorController();
            if ($verb == "GET") {
                switch ($url['funcao']) {
                    case '':
                        echo $controller->listarUtilizador();
                        break;
                    case 'id':
                        echo $controller->encontraUtilizador($url['id']);
                        break;
                }
            } else {
                switch ($url['funcao']) {
                    case 'gravar':
                        echo $controller->criacaoUtilizador($_POST);
                        break;
                    case 'editar':
                        echo $controller->edicaoUtilizador($url['id'], $_POST);
                        break;
                    case 'apagar':
                        echo $controller->remocaoUtilizador($url['id']);
                        break;
                }
            }
            break;

        case 'residencia':
            $controller = new ResidenciaController();
            if ($verb == "GET") {
                switch ($url['funcao']) {
                    case '':
                        echo $controller->listarResidencia();
                        break;
                    case 'id':
                        echo $controller->encontraResidencia($url['id']);
                        break;
                    case 'imagens':
                        echo $controller->listarImagensResidencia($url['id']);
                        break;
                }
            } else {
                switch ($url['funcao']) {
                    case 'gravar':
                        echo $controller->criacaoResidencia($_POST);
                        break;
                    case 'editar':
                        echo $controller->edicaoResidencia($url['id'], $_POST);
                        break;
                    case 'apagar':
                        echo $controller->remocaoResidencia($url['id']);
                        break;
                }
            }
            break;

        case 'arrendamento':
            // require_once("../Contoller/arrendamentoController.php");
            $controller = new ArrendamentoController();
            if ($verb == "GET") {
                switch ($url['funcao']) {
                    case '':
                        echo $controller->listarArrendamento();
                        break;
                    case 'id':
                        echo $controller->encontraArrendamento($url['id']);
                        break;
                }
            } else {
                switch ($url['funcao']) {
                    case 'arrendar':
                        if (!isset($_SESSION['idUtilizador'])) {
                            echo encode(['semSessao' => true]);
                            break;
                        }
                        $_POST['idUtilizador'] = $_SESSION['idUtilizador'];
                        echo $controller->arrendarResidencia($_POST);
                        break;
                    case 'gravar':
                        echo $controller->criacaoArrendamento($_POST);
                        break;
                    case 'editar':
                        echo $controller->edicaoArrendamento($url['id'], $_POST);
                        break;

                    case 'apagar':
                        echo $controller->remocaoArrendamento($url['id']);
                        break;
                }
            }
            break;

        case 'factura':
            // require_once("../Contoller/facturaController.php");
            $controller = new FacturaController();
            if ($verb == "GET") {
                switch ($url['funcao']) {
                    case '':
                        echo $controller->listarFactura();
                        break;
                    case 'id':
                        echo $controller->encontraFactura($url['id']);
                        break;
                }
            } else {

                switch ($url['funcao']) {
                    case 'gerarRendas':
                        echo $controller->gerarRendas();
                        break;
                    case 'gravar':
                        echo $controller->criacaoFactura($_POST);
                        break;
                    case 'editar':
                        echo $controller->edicaoFactura($url['id'], $_POST);
                        break;
                    case 'apagar':
                        echo $controller->remocaoFactura($url['id']);
                        break;
                }
            }
            break;

        case 'pagamento':
            // require_once("../Contoller/pagamentoController.php");
            $controller = new PagamentoController();
            if ($verb == "GET") {
                switch ($url['funcao']) {
                    case '':
                        echo $controller->listarPagamento();
                        break;
                    case 'id':
                        echo $controller->encontraPagamento($url['id']);
                        break;
                }
            } else {
                switch ($url['funcao']) {
                    case 'gravar':
                        echo $controller->criacaoPagamento($_POST);
                        break;
                    case 'editar':
                        echo $controller->edicaoPagamento($url['id'], $_POST);
                        break;
                    case 'apagar':
                        echo $controller->remocaoPagamento($url['id']);
                        break;
                }
            }
            break;

        case 'dependente':
            // require_once("../Contoller/dependentesController.php");
            $controller = new DependentesController();
            if ($verb == "GET") {
                switch ($url['funcao']) {
                    case '':
                        echo $controller->listarDependente();
                        break;
                    case 'id':
                        echo $controller->encontraDependente($url['id']);
                        break;
                }
            } else {
                switch ($url['funcao']) {
                    case 'gravar':
                        echo $controller->criacaoDependente($_POST);
                        break;
                    case 'editar':
                        echo $controller->edicaoDependente($url['id'], $_POST);
                        break;
                    case 'apagar':
                        echo $controller->remocaoDependente($url['id']);
                        break;
                }
            }
            break;

        case 'pedidoManutencao':
            // require_once("../Contoller/solicitarManutencaoController.php");
            $controller = new SolicitarManutencaoController();
            if ($verb == "GET") {
                switch ($url['funcao']) {
                    case '':
                        echo $controller->listarPedidoManutencao();
                        break;
                    case 'id':
                        echo $controller->encontraPedidoManutencao($url['id']);
                        break;
                }
            } else {
                switch ($url['funcao']) {
                    case 'gravar':
                        if (!isset($_SESSION['idUtilizador'])) {
                            echo msgReturn("Sem sessão iniciada", 0);
                            break;
                        }
                        $_POST['idUtilizador'] = $_SESSION['idUtilizador'];
                        echo $controller->criacaoPedidoManutencao($_POST);
                        break;
                    case 'editar':
                        echo $controller->edicaoPedidoManutencao($url['id'], $_POST);
                        break;
                    case 'apagar':
                        echo $controller->remocaoPedidoManutencao($url['id']);
                        break;
                }
            }
            break;
        case 'leituraAgua':
            // require_once("../Contoller/leituraAguaController.php");
            $controller = new LeituraAguaController();
            if ($verb == "GET") {
                switch ($url['funcao']) {
                    case '':
                        echo $controller->listarLeituraAgua();
                        break;
                    case 'id':
                        echo $controller->encontraLeituraAgua($url['id']);
                        break;
                }
            } else {
                switch ($url['funcao']) {
                    case 'gravar':
                        echo $controller->criacaoLeituraAgua($_POST);
                        break;
                    case 'editar':
                        echo $controller->edicaoLeituraAgua($url['id'], $_POST);
                        break;
                    case 'apagar':
                        echo $controller->remocaoLeituraAgua($url['id']);
                        break;
                }
            }
            break;
        case 'mensagem':
            // require_once("../Contoller/mensagemController.php");
            $controller = new MensagemController();
            if ($verb == "GET") {
                switch ($url['funcao']) {
                    case '':
                        echo $controller->listarMensagem();
                        break;
                    case 'id':
                        echo $controller->encontraMensagem($url['id']);
                        break;
                }
            } else {
                switch ($url['funcao']) {
                    case 'gravar':
                        echo $controller->criacaoMensagem($_POST);
                        break;
                    case 'editar':
                        echo $controller->edicaoMensagem($url['id'], $_POST);
                        break;
                    case 'apagar':
                        echo $controller->remocaoMensagem($url['id']);
                        break;
                }
            }
            break;
        case 'pagamentoEnergia':
            $controller = new PagamentoEnergiaController();

            if ($verb == "GET") {
                switch ($url['funcao']) {
                    case '':
                        echo $controller->listarPagamentoEnergia();
                        break;
                    case 'id':
                        echo $controller->encontraPagamentoEnergia($url['id']);
                        break;
                }
            } else {
                switch ($url['funcao']) {
                    case 'gravar':
                        echo $controller->criacaoPagamentoEnergia($_POST);
                        break;
                    case 'editar':
                        echo $controller->edicaoPagamentoEnergia($url['id'], $_POST);
                        break;
                    case 'apagar':
                        echo $controller->remocaoPagamentoEnergia($url['id']);
                        break;
                }
            }
            break;

        case 'sessao':
            $controller = new AutenticacaoController();

            if ($verb == "GET") {
                echo $controller->sessaoActual();
            } else {
                switch ($url['funcao']) {
                    case 'entrar':
                        echo $controller->entrar($_POST);
                        break;
                    case 'criarConta':
                        echo $controller->criarConta($_POST);
                        break;
                    case 'sair':
                        echo $controller->sair();
                        break;
                }
            }
            break;

        default:
            echo msgReturn("Entidade não encontrada", 0);
            break;
    }
} else {
    echo msgReturn("Nenhuma entidade foi indicada", 0);
}