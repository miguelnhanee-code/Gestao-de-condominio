<?php

include_once(__DIR__ . "/../Model/dependentesModel.php");

$conexao = mysqli_connect("localhost", "root", "", "gestaocondominio");

function listarDependente()
{
    global $conexao;
    $dependentes = array();
    $sql = "select * from dependente";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $dependente = new Dependente(
                $rs['idDependente'],
                $rs['idUtilizador'],
                $rs['nome'],
                $rs['parentesco'],
                $rs['numero_bi']
            );
            array_push($dependentes, $dependente);
        }
    }

    return $dependentes;
}

function criacaoDependente($dependente)
{
    global $conexao;
    $sql = "insert into dependente (idUtilizador, nome, parentesco, numero_bi)
        values ('{$dependente->getIdUtilizador()}',
        '{$dependente->getNome()}',
        '{$dependente->getParentesco()}',
        '{$dependente->getNumeroBi()}')";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        echo "Dependente inserido";
    } else {
        echo "Ocorreu um erro ao gravar os dados: " . mysqli_error($conexao);
    }
}

function remocaoDependente($idDependente)
{
    global $conexao;
    $sql = "delete from dependente where idDependente=" . $idDependente;
    mysqli_query($conexao, $sql);
}

function edicaoDependente($dependente)
{
    global $conexao;
    $sql = "update dependente set
        idUtilizador='{$dependente->getIdUtilizador()}',
        nome='{$dependente->getNome()}',
        parentesco='{$dependente->getParentesco()}',
        numero_bi='{$dependente->getNumeroBi()}'
        where idDependente={$dependente->getIdDependente()}";
    $result = mysqli_query($conexao, $sql);

    if (!$result) {
        echo "Ocorreu um erro ao atualizar os dados: " . mysqli_error($conexao);
    }
}

function encontraDependente($id)
{
    global $conexao;
    $sql = "select * from dependente where idDependente=" . $id;
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        return new Dependente(
            $rs['idDependente'],
            $rs['idUtilizador'],
            $rs['nome'],
            $rs['parentesco'],
            $rs['numero_bi']
        );
    }

    return null;
}