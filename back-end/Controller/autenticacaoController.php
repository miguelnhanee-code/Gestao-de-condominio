<?php

include_once(__DIR__ . "/utilizadorController.php");
include_once(__DIR__ . "/../Model/arrendamentoModel.php");

class AutenticacaoController
{
    public function entrar($dados)
    {
        $utilizador = Utilizador::getByEmail(trim($dados['email']));

        if ($utilizador === null || !password_verify($dados['senha'], $utilizador->getSenha())) {
            return msgReturn("E-mail ou palavra-passe incorrectos", 0);
        }

        session_regenerate_id(true);

        $_SESSION['idUtilizador'] = $utilizador->getIdUtilizador();
        $_SESSION['email'] = $utilizador->getEmail();
        $_SESSION['nome'] = $utilizador->getNome();
        $_SESSION['perfil'] = $utilizador->getPerfil();

        return $this->sessaoActual();
    }

    public function criarConta($dados)
    {
        $dados['nome'] = trim($dados['nome'] . " " . $dados['apelido']);

        $controller = new UtilizadorController();
        $resposta = $controller->criacaoContaResidente($dados);

        if (json_decode($resposta)->id != 1) {
            return $resposta;
        }

        // conta criada: fica logo com a sessão iniciada
        return $this->entrar($dados);
    }

    public function sessaoActual()
    {
        if (!isset($_SESSION['idUtilizador'])) {
            return msgReturn("Sem sessão iniciada", 0);
        }

        return encode([
            'id' => 1,
            'idUtilizador' => $_SESSION['idUtilizador'],
            'nome' => $_SESSION['nome'],
            'perfil' => $_SESSION['perfil'],
            'temResidencia' => Arrendamento::verificarAtivo((int) $_SESSION['idUtilizador'])
        ]);
    }

    public function sair()
    {
        $_SESSION = array();
        if (ini_get('session.use_cookies')) {
            $parametrosCookie = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $parametrosCookie['path'],
                $parametrosCookie['domain'],
                $parametrosCookie['secure'],
                $parametrosCookie['httponly']
            );
        }

        if (session_status() === PHP_SESSION_ACTIVE && !session_destroy()) {
            return msgReturn("Não foi possível terminar a sessão", 0);
        }

        return msgReturn("Sessão terminada", 1);
    }
}