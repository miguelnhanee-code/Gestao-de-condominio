<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/dependentesModel.php");

class DependentesController
{
    private Dependente $dependente;

    public function __construct() {}

    public function listarDependente()
    {
        return encode(Dependente::getAll());
    }

    public function encontraDependente($idDependente)
    {
        $dependente = Dependente::getDependenteById($idDependente);
        if ($dependente) {
            return encode($dependente);
        }
    }

    public function criacaoDependente($dependente)
    {
        $this->dependente = new Dependente(
            $dependente['idDependente'],
            $dependente['idUtilizador'],
            $dependente['nome'],
            $dependente['parentesco'],
            $dependente['numero_bi']
        );

        if ($this->dependente->save()) {
            return msgReturn("Sucesso! Dependente adicionado", 1);
        }

        return msgReturn("Erro! Não consegui adicionar dependente", 0);
    }

    public function edicaoDependente($idDependente, $dependente)
    {
        $this->dependente = Dependente::getDependente($idDependente);
        if ($this->dependente == null) {
            return msgReturn("Erro! Dependente não encontrado", 0);
        }

        $this->dependente->setIdUtilizador($dependente['idUtilizador']);
        $this->dependente->setNome($dependente['nome']);
        $this->dependente->setParentesco($dependente['parentesco']);
        $this->dependente->setNumeroBi($dependente['numero_bi']);

        if ($this->dependente->update()) {
            return msgReturn("Sucesso! Dependente actualizado", 1);
        }

        return msgReturn("Erro! Não consegui actualizar dependente", 0);
    }

    public function remocaoDependente($idDependente)
    {
        $this->dependente = Dependente::getDependente($idDependente);
        if ($this->dependente == null) {
            return msgReturn("Erro! Dependente não encontrado", 0);
        }

        if ($this->dependente->deleta()) {
            return msgReturn("Sucesso! Dependente removido", 1);
        }

        return msgReturn("Erro! Não consegui remover dependente", 0);
    }
}
