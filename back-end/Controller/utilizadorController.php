
<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/utilizador.php");
include_once(__DIR__ . "/sessaoController.php");

function criacaoContaResidente($utilizador)
{
    $email = trim($utilizador->getEmail());

    if (Utilizador::getByEmail($email) !== null) {
        return ["sucesso" => false, "mensagem" => "O utilizador já existe"];
    }

    $novoUtilizador = new Utilizador(
        null,
        trim($utilizador->getNome()),
        password_hash($utilizador->getSenha(), PASSWORD_DEFAULT),
        "",
        $email,
        trim($utilizador->getTelefone()),
        "Ativo",
        "Residente"
    );

    if ($novoUtilizador->save()) {
        return ["sucesso" => true, "mensagem" => "Conta criada com sucesso"];
    }

    return ["sucesso" => false, "mensagem" => "Ocorreu um erro ao gravar os dados"];
}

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

function listarUtilizador()
{
    $utilizadores = Utilizador::getAll();
    return $utilizadores;
}

function criacaoUtilizador($utilizador)
{
    if (Utilizador::getByEmail($utilizador->getEmail()) !== null) {
        echo "O utilizador já existe";
        return false;
    }

    $utilizador->setSenha(password_hash($utilizador->getSenha(), PASSWORD_DEFAULT));

    $resultado = $utilizador->save();

    if ($resultado) {
        echo "Utilizador inserido";
    } else {
        echo "Ocorreu um erro ao gravar os dados";
    }

    return $resultado;
}

function remocaoUtilizador($idUtilizador)
{
    $utilizador = Utilizador::getUtilizador($idUtilizador);

    if ($utilizador != null) {
        $resultado = $utilizador->deleta();
        return $resultado;
    }

    return false;
}

function edicaoUtilizador($utilizador)
{
    $resultado = $utilizador->update();

    if ($resultado) {
        echo "Utilizador actualizado";
    } else {
        echo "Ocorreu um erro ao actualizar os dados";
    }

    return $resultado;
}

function encontraUtilizador($idUtilizador)
{
    $utilizador = Utilizador::getUtilizador($idUtilizador);
    return $utilizador;
}
