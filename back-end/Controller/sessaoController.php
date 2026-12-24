<?php

class Sessao
{
    private $logado = false;
    public $idUtilizador;
    public $email;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->verificar_login();
    }

    private function verificar_login()
    {
        if (isset($_SESSION['idUtilizador'], $_SESSION['email'])) {
            $this->idUtilizador = $_SESSION['idUtilizador'];
            $this->email = $_SESSION['email'];
            $this->logado = true;
        } else {
            unset($this->idUtilizador, $this->email);
            $this->logado = false;
        }
    }

    public function esta_logado()
    {
        return $this->logado;
    }

    public function login($utilizador)
    {
        if (!$utilizador) {
            return;
        }

        $_SESSION['idUtilizador'] = $utilizador['idUtilizador'];
        $_SESSION['email'] = $utilizador['email'];
        $_SESSION['nome'] = $utilizador['nome'];
        $_SESSION['perfil'] = $utilizador['perfil'];

        $this->idUtilizador = $_SESSION['idUtilizador'];
        $this->email = $_SESSION['email'];
        $this->logado = true;
    }

    public function logout()
    {
        unset(
            $_SESSION['idUtilizador'],
            $_SESSION['email'],
            $_SESSION['nome'],
            $_SESSION['perfil'],
            $this->idUtilizador,
            $this->email
        );

        $this->logado = false;
    }
}

$sessao = new Sessao();


function login($email, $senha)
{
    global $sessao;

    $utilizador = Utilizador::getByEmail(trim($email));
    if ($utilizador === null) {
        return "E-mail não encontrado";
    }

    if (!password_verify($senha, $utilizador->getSenha())) {
        return "Palavra-passe incorreta";
    }

    $sessao->login(array(
        'idUtilizador' => $utilizador->getIdUtilizador(),
        'email' => $utilizador->getEmail(),
        'nome' => $utilizador->getNome(),
        'perfil' => $utilizador->getPerfil()
    ));
    registarAccao("Log in");

    if (
        $utilizador->getPerfil() === "Residente" &&
        isset($_SESSION['idResidenciaSelecionada']) &&
        $_SESSION['idResidenciaSelecionada'] > 0
    ) {
        header("Location: pagamentoRenda.php");
        exit();
    }

    $destinos = [
        "Administrador" => "admin-inicio.php",
        "Tecnico" => "tecnico-inicio.php"
    ];

    $destino = $destinos[$utilizador->getPerfil()] ?? "residente-inicio.php";
    header("Location: " . $destino);
    exit();
}

function registarAccao($acao)
{
    error_log("Kaya Hina: " . $acao);
}
