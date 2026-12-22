<?php

class Utilizador
{
    private $idUtilizador;
    private $nome;
    private $senha;
    private $nr_bi;
    private $email;
    private $telefone;
    private $estado;
    private $perfil;

    public function __construct($idUtilizador, $nome, $senha, $nr_bi, $email, $telefone, $estado, $perfil)
    {
        $this->idUtilizador = $idUtilizador;
        $this->nome = $nome;
        $this->senha = $senha;
        $this->nr_bi = $nr_bi;
        $this->email = $email;
        $this->telefone = $telefone;
        $this->estado = $estado;
        $this->perfil = $perfil;
    }

    public function getIdUtilizador()
    {
        return $this->idUtilizador;
    }

    public function setIdUtilizador($idUtilizador)
    {
        $this->idUtilizador = $idUtilizador;
        return $this;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
        return $this;
    }

    public function getSenha()
    {
        return $this->senha;
    }

    public function setSenha($senha)
    {
        $this->senha = $senha;
        return $this;
    }

    public function getNr_bi()
    {
        return $this->nr_bi;
    }

    public function setNr_bi($nr_bi)
    {
        $this->nr_bi = $nr_bi;
        return $this;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = $email;
        return $this;
    }

    public function getTelefone()
    {
        return $this->telefone;
    }

    public function setTelefone($telefone)
    {
        $this->telefone = $telefone;
        return $this;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
        return $this;
    }

    public function getPerfil()
    {
        return $this->perfil;
    }

    public function setPerfil($perfil)
    {
        $this->perfil = $perfil;
        return $this;
    }
}