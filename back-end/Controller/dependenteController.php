
<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/dependentesModel.php");

function listarDependente()
{
    $dependentes = Dependente::getAll();
    return $dependentes;
}

function criacaoDependente($dependente)
{
    $resultado = $dependente->save();

    if ($resultado) {
        echo "Dependente inserido";
    } else {
        echo "Ocorreu um erro ao gravar os dados";
    }

    return $resultado;
}

function remocaoDependente($idDependente)
{
    $dependente = Dependente::getDependente($idDependente);

    if ($dependente != null) {
        $resultado = $dependente->deleta();
        return $resultado;
    }

    return false;
}

function edicaoDependente($dependente)
{
    $resultado = $dependente->update();

    if ($resultado) {
        echo "Dependente actualizado";
    } else {
        echo "Ocorreu um erro ao actualizar os dados";
    }

    return $resultado;
}

function encontraDependente($idDependente)
{
    $dependente = Dependente::getDependente($idDependente);
    return $dependente;
}
