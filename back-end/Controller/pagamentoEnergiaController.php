<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/pagamentoEnergiaModel.php");

class PagamentoEnergiaController
{
    private PagamentoEnergia $pagamentoEnergia;

    public function __construct() {}

    public function calcularConsumoKwh($valor)
    {
        return $valor / 8.44;
    }

    public function listarPagamentoEnergia()
    {
        return encode(PagamentoEnergia::getAll());
    }

    public function encontraPagamentoEnergia($idPagamentoEnergia)
    {
        $pagamentoEnergia = PagamentoEnergia::getPagamentoEnergiaById($idPagamentoEnergia);
        if ($pagamentoEnergia) {
            return encode($pagamentoEnergia);
        }
    }

    public function criacaoPagamentoEnergia($pagamentoEnergia)
    {
        $this->pagamentoEnergia = new PagamentoEnergia(
            $pagamentoEnergia['idPagamentoEnergia'],
            $pagamentoEnergia['idResidencia'],
            $pagamentoEnergia['data_pagamento'],
            $pagamentoEnergia['valor'],
            $pagamentoEnergia['consumo']
        );

        if ($this->pagamentoEnergia->save()) {
            return msgReturn("Sucesso! Pagamento de energia adicionado", 1);
        }

        return msgReturn("Erro! Não consegui adicionar pagamento de energia", 0);
    }

    public function edicaoPagamentoEnergia($idPagamentoEnergia, $pagamentoEnergia)
    {
        $this->pagamentoEnergia = PagamentoEnergia::getPagamentoEnergia($idPagamentoEnergia);
        if ($this->pagamentoEnergia == null) {
            return msgReturn("Erro! Pagamento de energia não encontrado", 0);
        }

        $this->pagamentoEnergia->setIdResidencia($pagamentoEnergia['idResidencia']);
        $this->pagamentoEnergia->setDataPagamento($pagamentoEnergia['data_pagamento']);
        $this->pagamentoEnergia->setValor($pagamentoEnergia['valor']);
        $this->pagamentoEnergia->setConsumo($pagamentoEnergia['consumo']);

        if ($this->pagamentoEnergia->update()) {
            return msgReturn("Sucesso! Pagamento de energia actualizado", 1);
        }

        return msgReturn("Erro! Não consegui actualizar pagamento de energia", 0);
    }

    public function remocaoPagamentoEnergia($idPagamentoEnergia)
    {
        $this->pagamentoEnergia = PagamentoEnergia::getPagamentoEnergia($idPagamentoEnergia);
        if ($this->pagamentoEnergia == null) {
            return msgReturn("Erro! Pagamento de energia não encontrado", 0);
        }

        if ($this->pagamentoEnergia->deleta()) {
            return msgReturn("Sucesso! Pagamento de energia removido", 1);
        }

        return msgReturn("Erro! Não consegui remover pagamento de energia", 0);
    }

    public function listarPagamentosEnergia($idResidencia)
    {
        return encode(PagamentoEnergia::getByResidencia($idResidencia));
    }
}
