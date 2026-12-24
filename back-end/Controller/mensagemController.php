
<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/mensagemModel.php");

function listarMensagem()
{
    $mensagens = Mensagem::getAll();
    return $mensagens;
}

function criacaoMensagem($mensagem)
{
    $resultado = $mensagem->save();

    if ($resultado) {
        echo "Mensagem inserida";
    } else {
        echo "Ocorreu um erro ao gravar os dados";
    }

    return $resultado;
}

function remocaoMensagem($idMensagem)
{
    $mensagem = Mensagem::getMensagem($idMensagem);

    if ($mensagem != null) {
        $resultado = $mensagem->deleta();
        return $resultado;
    }

    return false;
}

function edicaoMensagem($mensagem)
{
    $resultado = $mensagem->update();

    if ($resultado) {
        echo "Mensagem actualizada";
    } else {
        echo "Ocorreu um erro ao actualizar os dados";
    }

    return $resultado;
}

function encontraMensagem($idMensagem)
{
    $mensagem = Mensagem::getMensagem($idMensagem);
    return $mensagem;
}
