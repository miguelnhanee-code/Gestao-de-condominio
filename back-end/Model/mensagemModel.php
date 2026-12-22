<?php

class Mensagem
{
    private $idMensagem;
    private $idUtilizador;
    private $tipo;
    private $conteudo;
    private $data_envio;

    public function __construct($idMensagem, $idUtilizador, $tipo, $conteudo, $data_envio)
    {
        $this->idMensagem = $idMensagem;
        $this->idUtilizador = $idUtilizador;
        $this->tipo = $tipo;
        $this->conteudo = $conteudo;
        $this->data_envio = $data_envio;
    }

    public function getIdMensagem()
    {
        return $this->idMensagem;
    }

    public function setIdMensagem($idMensagem)
    {
        $this->idMensagem = $idMensagem;
    }

    public function getIdUtilizador()
    {
        return $this->idUtilizador;
    }

    public function setIdUtilizador($idUtilizador)
    {
        $this->idUtilizador = $idUtilizador;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
    }

    public function getConteudo()
    {
        return $this->conteudo;
    }

    public function setConteudo($conteudo)
    {
        $this->conteudo = $conteudo;
    }

    public function getData_envio()
    {
        return $this->data_envio;
    }

    public function setData_envio($data_envio)
    {
        $this->data_envio = $data_envio;
    }
}
