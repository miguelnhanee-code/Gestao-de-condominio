<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/mensagemModel.php");

class MensagemController
{
    private Mensagem $mensagem;

    public function __construct() {}

    public function listarMensagem()
    {
        return encode(Mensagem::getAll());
    }

    public function encontraMensagem($idMensagem)
    {
        $mensagem = Mensagem::getMensagemById($idMensagem);
        if ($mensagem) {
            return encode($mensagem);
        }
    }

    public function criacaoMensagem($mensagem)
    {
        $this->mensagem = new Mensagem(
            $mensagem['idMensagem'],
            $mensagem['idUtilizador'],
            $mensagem['tipo'],
            $mensagem['conteudo'],
            $mensagem['data_envio']
        );

        if ($this->mensagem->save()) {
            return msgReturn("Sucesso! Mensagem adicionada", 1);
        }

        return msgReturn("Erro! Não consegui adicionar mensagem", 0);
    }

    public function edicaoMensagem($idMensagem, $mensagem)
    {
        $this->mensagem = Mensagem::getMensagem($idMensagem);
        if ($this->mensagem == null) {
            return msgReturn("Erro! Mensagem não encontrada", 0);
        }

        $this->mensagem->setIdUtilizador($mensagem['idUtilizador']);
        $this->mensagem->setTipo($mensagem['tipo']);
        $this->mensagem->setConteudo($mensagem['conteudo']);
        $this->mensagem->setData_envio($mensagem['data_envio']);

        if ($this->mensagem->update()) {
            return msgReturn("Sucesso! Mensagem actualizada", 1);
        }

        return msgReturn("Erro! Não consegui actualizar mensagem", 0);
    }

    public function remocaoMensagem($idMensagem)
    {
        $this->mensagem = Mensagem::getMensagem($idMensagem);
        if ($this->mensagem == null) {
            return msgReturn("Erro! Mensagem não encontrada", 0);
        }

        if ($this->mensagem->deleta()) {
            return msgReturn("Sucesso! Mensagem removida", 1);
        }

        return msgReturn("Erro! Não consegui remover mensagem", 0);
    }
}
