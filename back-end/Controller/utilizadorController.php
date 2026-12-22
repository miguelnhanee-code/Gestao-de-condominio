<?php

include_once(__DIR__ . "/../Model/utilizador.php");

$conexao = mysqli_connect("localhost", "root", "", "gestaocondominio");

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





function criacaoContaResidente($utilizador)
{
    global $conexao;

    $email = trim($utilizador->getEmail());
    $consulta = mysqli_prepare($conexao, "select idUtilizador from utilizador where email = ? limit 1");
    mysqli_stmt_bind_param($consulta, "s", $email);
    mysqli_stmt_execute($consulta);
    mysqli_stmt_store_result($consulta);

    if (mysqli_stmt_num_rows($consulta) > 0) {
        mysqli_stmt_close($consulta);
        return ["sucesso" => false, "mensagem" => "O utilizador já existe"];
    }

    mysqli_stmt_close($consulta);

    $senha = password_hash($utilizador->getSenha(), PASSWORD_DEFAULT);
    $nome = trim($utilizador->getNome());
    $telefone = trim($utilizador->getTelefone());
    $nrBi = "";
    $estado = "Ativo";
    $perfil = "Residente";

    $sql = "insert into utilizador (idUtilizador, nome, senha, nr_bi, email, telefone, estado, perfil)
        values (null, ?, ?, ?, ?, ?, ?, ?)";
    $insercao = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param(
        $insercao,
        "sssssss",
        $nome,
        $senha,
        $nrBi,
        $email,
        $telefone,
        $estado,
        $perfil
    );

    if (mysqli_stmt_execute($insercao)) {
        mysqli_stmt_close($insercao);
        return ["sucesso" => true, "mensagem" => "Conta criada com sucesso"];
    }

    $erro = mysqli_stmt_error($insercao);
    mysqli_stmt_close($insercao);
    return ["sucesso" => false, "mensagem" => "Ocorreu um erro ao gravar os dados: " . $erro];
}


function login($email, $senha)
{
    global $conexao, $sessao;

    $email = trim($email);
    $consulta = mysqli_prepare($conexao, "select * from utilizador where email = ? limit 1");
    mysqli_stmt_bind_param($consulta, "s", $email);
    mysqli_stmt_execute($consulta);
    $resultado = mysqli_stmt_get_result($consulta);
    $utilizador = mysqli_fetch_assoc($resultado);
    mysqli_stmt_close($consulta);

    if (!$utilizador) {
        return "E-mail não encontrado";
    }

    if (!password_verify($senha, $utilizador['senha'])) {
        return "Palavra-passe incorreta";
    }

    $sessao->login($utilizador);
    registarAccao("Log in");

    // Verificar se existe uma residência selecionada
    if (
        $utilizador['perfil'] === "Residente" &&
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

    $destino = $destinos[$utilizador['perfil']] ?? "residente-inicio.php";

    header("Location: " . $destino);
    exit();
}


function registarAccao($acao)
{
    error_log("Kaya Hina: " . $acao);
}
function listarUtilizador()
{
    global $conexao;
    $utilizadores = array();
    $sql = "select * from utilizador";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $utilizador = new Utilizador(
                $rs['idUtilizador'],
                $rs['nome'],
                $rs['senha'],
                $rs['nr_bi'],
                $rs['email'],
                $rs['telefone'],
                $rs['estado'],
                $rs['perfil']
            );
            array_push($utilizadores, $utilizador);
        }
    }
    return $utilizadores;
}

function criacaoUtilizador($utilizador)
{
    global $conexao;

    $sql = "select * from utilizador where email='{$utilizador->getEmail()}'";
    $result = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "O utilizador já existe";
    } else {
        $senhaHash = password_hash($utilizador->getSenha(), PASSWORD_DEFAULT);
        $sql = "insert into utilizador (idUtilizador, nome, senha, nr_bi, email, telefone, estado, perfil)
        values (null, '{$utilizador->getNome()}', '{$senhaHash}',
        '{$utilizador->getNr_bi()}', '{$utilizador->getEmail()}',
        '{$utilizador->getTelefone()}', '{$utilizador->getEstado()}',
        '{$utilizador->getPerfil()}')";

        $result = mysqli_query($conexao, $sql);

        if ($result) {
            // registarAccao("Cadastrou utilizador");
            echo "Utilizador inserido";
        } else {
            echo "Ocorreu um erro ao gravar os dados";
        }
    }
}

function remocaoUtilizador($idUtilizador)
{
    global $conexao;
    $sql = "delete from utilizador where idUtilizador=" . $idUtilizador;
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        // registarAccao("Removeu utilizador");
    }
}

function edicaoUtilizador($utilizador)
{
    global $conexao;

    $sql = "update utilizador set nome='{$utilizador->getNome()}',
    senha='{$utilizador->getSenha()}',
    nr_bi='{$utilizador->getNr_bi()}',
    email='{$utilizador->getEmail()}',
    telefone='{$utilizador->getTelefone()}',
    estado='{$utilizador->getEstado()}',
    perfil='{$utilizador->getPerfil()}'
    where idUtilizador={$utilizador->getIdUtilizador()}";

    $result = mysqli_query($conexao, $sql);

    if ($result) {
        // registarAccao("Editou utilizador");
    } else {
        echo "Ocorreu um erro ao atualizar os dados";
    }
}

function encontraUtilizador($id)
{
    global $conexao;
    $sql = "select * from utilizador where idUtilizador=" . $id;
    $result = mysqli_query($conexao, $sql);

    $rs = mysqli_fetch_assoc($result);

    $utilizador = new Utilizador(
        $rs['idUtilizador'],
        $rs['nome'],
        $rs['senha'],
        $rs['nr_bi'],
        $rs['email'],
        $rs['telefone'],
        $rs['estado'],
        $rs['perfil']
    );

    return $utilizador;
}
