<?php

include_once(__DIR__ . "/../Model/mensagemModel.php");

$conexao = mysqli_connect("localhost", "root", "", "gestaocondominio");

function listarMensagem()
{
    global $conexao;
    $mensagens = array();
    $sql = "select * from mensagem";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $mensagem = new Mensagem(
                $rs['idMensagem'],
                $rs['idUtilizador'],
                $rs['tipo'],
                $rs['conteudo'],
                $rs['data_envio']
            );
            array_push($mensagens, $mensagem);
        }
    }

    return $mensagens;
}

function criacaoMensagem($mensagem)
{
    global $conexao;
    $sql = "insert into mensagem (idUtilizador, tipo, conteudo, data_envio)
        values ('{$mensagem->getIdUtilizador()}',
        '{$mensagem->getTipo()}',
        '{$mensagem->getConteudo()}',
        '{$mensagem->getData_envio()}')";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        echo "Mensagem inserida";
    } else {
        echo "Ocorreu um erro ao gravar os dados: " . mysqli_error($conexao);
    }
}

function remocaoMensagem($idMensagem)
{
    global $conexao;
    $sql = "delete from mensagem where idMensagem=" . $idMensagem;
    mysqli_query($conexao, $sql);
}

function edicaoMensagem($mensagem)
{
    global $conexao;
    $sql = "update mensagem set
        idUtilizador='{$mensagem->getIdUtilizador()}',
        tipo='{$mensagem->getTipo()}',
        conteudo='{$mensagem->getConteudo()}',
        data_envio='{$mensagem->getData_envio()}'
        where idMensagem={$mensagem->getIdMensagem()}";
    $result = mysqli_query($conexao, $sql);

    if (!$result) {
        echo "Ocorreu um erro ao atualizar os dados: " . mysqli_error($conexao);
    }
}

function encontraMensagem($id)
{
    global $conexao;
    $sql = "select * from mensagem where idMensagem=" . $id;
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        return new Mensagem(
            $rs['idMensagem'],
            $rs['idUtilizador'],
            $rs['tipo'],
            $rs['conteudo'],
            $rs['data_envio']
        );
    }

    return null;
}
