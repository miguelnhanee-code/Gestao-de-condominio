
<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/residenciaModel.php");

$idResidenciaCriada = 0;

function listarResidencia()
{
    $residencias = Residencia::getAll();
    return $residencias;
}

function criacaoResidencia($residencia)
{
    global $idResidenciaCriada;

    $idResidenciaCriada = $residencia->save();

    if ($idResidenciaCriada) {
        echo "Residência inserida";
    } else {
        echo "Ocorreu um erro ao gravar os dados";
    }

    return $idResidenciaCriada;
}

function remocaoResidencia($idResidencia)
{
    $residencia = Residencia::getResidencia($idResidencia);

    if ($residencia != null) {
        $resultado = $residencia->deleta();
        return $resultado;
    }

    return false;
}

function edicaoResidencia($residencia)
{
    $resultado = $residencia->update();

    if ($resultado) {
        echo "Residência actualizada";
    } else {
        echo "Ocorreu um erro ao actualizar os dados";
    }

    return $resultado;
}

function encontraResidencia($idResidencia)
{
    $residencia = Residencia::getResidencia($idResidencia);
    return $residencia;
}

function listarImagensResidencia($idResidencia)
{
    $imagens = Residencia::getImagens((int) $idResidencia);
    return $imagens;
}

function guardarImagem($campo)
{
    if (!isset($_FILES[$campo]) || $_FILES[$campo]['error'] !== UPLOAD_ERR_OK) {
        return "";
    }

    $pasta = __DIR__ . "/../../front-end/uploads/residencias/";

    if (!is_dir($pasta)) {
        mkdir($pasta, 0777, true);
    }

    $extensao = pathinfo($_FILES[$campo]['name'], PATHINFO_EXTENSION);
    $nome = uniqid() . "." . $extensao;

    move_uploaded_file($_FILES[$campo]['tmp_name'], $pasta . $nome);

    return "uploads/residencias/" . $nome;
}

function ultimoIdResidencia()
{
    global $idResidenciaCriada;
    return $idResidenciaCriada;
}

function criacaoImagemResidencia($idResidencia, $caminho, $ordem)
{
    $resultado = Residencia::guardarImagemResidencia($idResidencia, $caminho, $ordem);
    return $resultado;
}
