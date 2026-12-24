<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/arrendamentoModel.php");

class ArrendamentoController
{
    private Arrendamento $arrendamento;

    public function __construct() {}

    public function listarArrendamento()
    {
        return encode(Arrendamento::getAll());
    }

    public function encontraArrendamento($idArrendamento)
    {
        $arrendamento = Arrendamento::getArrendamentoById($idArrendamento);
        if ($arrendamento) {
            return encode($arrendamento);
        }
    }

    public function criacaoArrendamento($arrendamento)
    {
        if (Arrendamento::verificarResidenciaAtiva($arrendamento['idResidencia'])) {
            return msgReturn("Esta residência já se encontra arrendada", 0);
        }

        $this->arrendamento = new Arrendamento(
            $arrendamento['idArrendamento'],
            $arrendamento['idUtilizador'],
            $arrendamento['idResidencia'],
            $arrendamento['data_arrendamento'],
            $arrendamento['estado']
        );

        if ($this->arrendamento->save()) {
            return msgReturn("Sucesso! Arrendamento adicionado", 1);
        }

        return msgReturn("Erro! Não consegui adicionar arrendamento", 0);
    }

    public function edicaoArrendamento($idArrendamento, $arrendamento)
    {
        $this->arrendamento = Arrendamento::getArrendamento($idArrendamento);
        if ($this->arrendamento == null) {
            return msgReturn("Erro! Arrendamento não encontrado", 0);
        }

        if (Arrendamento::verificarResidenciaAtiva(
            $arrendamento['idResidencia'],
            $idArrendamento
        )) {
            return msgReturn("Esta residência já se encontra arrendada", 0);
        }

        $this->arrendamento->setIdUtilizador($arrendamento['idUtilizador']);
        $this->arrendamento->setIdResidencia($arrendamento['idResidencia']);
        $this->arrendamento->setData_arrendamento($arrendamento['data_arrendamento']);
        $this->arrendamento->setEstado($arrendamento['estado']);

        if ($this->arrendamento->update()) {
            return msgReturn("Sucesso! Arrendamento actualizado", 1);
        }

        return msgReturn("Erro! Não consegui actualizar arrendamento", 0);
    }

    public function remocaoArrendamento($idArrendamento)
    {
        $this->arrendamento = Arrendamento::getArrendamento($idArrendamento);
        if ($this->arrendamento == null) {
            return msgReturn("Erro! Arrendamento não encontrado", 0);
        }

        if ($this->arrendamento->deleta()) {
            return msgReturn("Sucesso! Arrendamento removido", 1);
        }

        return msgReturn("Erro! Não consegui remover arrendamento", 0);
    }

    public function verificarArrendamento($idUtilizador)
    {
        return Arrendamento::verificarAtivo($idUtilizador);
    }

    public function encontraArrendamentoAtivo($idUtilizador)
    {
        return Arrendamento::getArrendamentoAtivo($idUtilizador);
    }
}
