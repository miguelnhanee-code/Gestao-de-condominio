<?php

include_once(__DIR__ . "/../model/residenciaModel.php");
// include_once(__DIR__ . "/controllerLog.php");

$conexao = mysqli_connect("localhost", "root", "", "gestaocondominio");
function listarResidencia()
{
    global $conexao;
    $residencias = array();
    $sql = "select * from residencia";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $residencia = new Residencia(
                $rs['idResidencia'],
                $rs['tipologia'],
                $rs['descricao'],
                $rs['valor_mensal'],
                $rs['contador_agua'],
                $rs['foto'],
                $rs['estado']
            );
            array_push($residencias, $residencia);
        }
    }
    return $residencias;
}

function criacaoResidencia($residencia)
{
    global $conexao;
    $sql = "select * from residencia where tipologia='{$residencia->getTipologia()}'";
    $result = mysqli_query($conexao, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        echo "A residência já existe";
    } else {
        $sql = "insert into residencia (tipologia, descricao, valor_mensal, contador_agua, foto, estado) values ('{$residencia->getTipologia()}', '{$residencia->getDescricao()}', '{$residencia->getValorMensal()}', '{$residencia->getContadorAgua()}', '{$residencia->getFoto()}', '{$residencia->getEstado()}')";
        $result = mysqli_query($conexao, $sql);
        if ($result) {
            echo "Residência inserida";
            // registarAccao("Cadastrou residencia");
        } else {
            echo "Ocorreu um erro ao gravar os dados: " . mysqli_error($conexao);
        }
    }
}

function remocaoResidencia($idResidencia)
{
    global $conexao;
    $sql = "delete from residencia where idResidencia=" . $idResidencia;
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        // registarAccao("Removeu residencia");
    }
}

function edicaoResidencia($residencia)
{
    global $conexao;
    $sql = "update residencia set tipologia='{$residencia->getTipologia()}', descricao='{$residencia->getDescricao()}', valor_mensal='{$residencia->getValorMensal()}', contador_agua='{$residencia->getContadorAgua()}', foto='{$residencia->getFoto()}', estado='{$residencia->getEstado()}' where idResidencia={$residencia->getIdResidencia()}";
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        // registarAccao("Editou residencia");
    } else {
        echo "Ocorreu um erro ao atualizar os dados: " . mysqli_error($conexao);
    }
}

function encontraResidencia($id)
{
    global $conexao;
    $sql = "select * from residencia where idResidencia=" . $id;
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        return new Residencia(
            $rs['idResidencia'],
            $rs['tipologia'],
            $rs['descricao'],
            $rs['valor_mensal'],
            $rs['contador_agua'],
            $rs['foto'],
            $rs['estado']
        );
    }

    return null;
}

function listarImagensResidencia($idResidencia)
{
    global $conexao;
    $imagens = array();
    $idResidencia = (int) $idResidencia;
    $sql = "select caminhoImagem from imagem_residencia
        where idResidencia={$idResidencia}
        order by ordem";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            array_push($imagens, $rs['caminhoImagem']);
        }
    }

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
    global $conexao;
    return mysqli_insert_id($conexao);
}

function criacaoImagemResidencia($idResidencia, $caminho, $ordem)
{
    global $conexao;
    $sql = "insert into imagem_residencia (idResidencia, caminhoImagem, ordem)
        values ('{$idResidencia}', '{$caminho}', '{$ordem}')";
    mysqli_query($conexao, $sql);
}
