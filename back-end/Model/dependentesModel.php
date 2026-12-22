<?php

class Dependente
{
    private $idDependente;
    private $idUtilizador;
    private $nome;
    private $parentesco;
    private $numero_bi;

    public function __construct($idDependente, $idUtilizador, $nome, $parentesco, $numero_bi)
    {
        $this->idDependente = $idDependente;
        $this->idUtilizador = $idUtilizador;
        $this->nome = $nome;
        $this->parentesco = $parentesco;
        $this->numero_bi = $numero_bi;
    }

    public function getIdDependente()
    {
        return $this->idDependente;
    }

    public function setIdDependente($idDependente)
    {
        $this->idDependente = $idDependente;
    }

    public function getIdUtilizador()
    {
        return $this->idUtilizador;
    }

    public function setIdUtilizador($idUtilizador)
    {
        $this->idUtilizador = $idUtilizador;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function getParentesco()
    {
        return $this->parentesco;
    }

    public function setParentesco($parentesco)
    {
        $this->parentesco = $parentesco;
    }

    public function getNumeroBi()
    {
        return $this->numero_bi;
    }

    public function setNumeroBi($numero_bi)
    {
        $this->numero_bi = $numero_bi;
    }
}