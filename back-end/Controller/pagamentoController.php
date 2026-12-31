<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/pagamentoModel.php");
include_once(__DIR__ . "/../Model/facturaModel.php");


class PagamentoController
{
    private Pagamento $pagamento;

    public function __construct() {}

    public function listarPagamento()
    {
        return encode(Pagamento::getAll());
    }

    public function encontraPagamento($idPagamento)
    {
        $pagamento = Pagamento::getPagamentoById($idPagamento);
        if ($pagamento) {
            return encode($pagamento);
        }
    }


    public function criacaoPagamento($pagamento)
    {
        $this->pagamento = new Pagamento(
            null,
            $pagamento['idFactura'],
            $pagamento['metodo'],
            $pagamento['valor'],
            date('Y-m-d'),
            'Pago',
            $pagamento['telefone'] ?? '',
            $pagamento['referencia'] ?? '',
            $pagamento['transacao'] ?? ''
        );

        if ($this->pagamento->save()) {
            $factura = Factura::getFactura($pagamento['idFactura']);

            if ($factura != null) {
                $factura->setEstado('Pago');
                $factura->update();
            }

            return msgReturn("Sucesso! Pagamento efectuado", 1);
        }

        return msgReturn("Erro! Não consegui efectuar pagamento", 0);
    }

    public function edicaoPagamento($idPagamento, $pagamento)
    {
        $this->pagamento = Pagamento::getPagamento($idPagamento);
        if ($this->pagamento == null) {
            return msgReturn("Erro! Pagamento não encontrado", 0);
        }

        $this->pagamento->setIdFactura($pagamento['idFactura']);
        $this->pagamento->setMetodo($pagamento['metodo']);
        $this->pagamento->setValor($pagamento['valor']);
        $this->pagamento->setData_pagamento($pagamento['data_pagamento']);
        $this->pagamento->setEstado($pagamento['estado']);
        $this->pagamento->setTelefone($pagamento['telefone']);
        $this->pagamento->setReferencia($pagamento['referencia']);
        $this->pagamento->setTransacao($pagamento['transacao']);

        if ($this->pagamento->update()) {
            return msgReturn("Sucesso! Pagamento actualizado", 1);
        }

        return msgReturn("Erro! Não consegui actualizar pagamento", 0);
    }

    public function remocaoPagamento($idPagamento)
    {
        $this->pagamento = Pagamento::getPagamento($idPagamento);
        if ($this->pagamento == null) {
            return msgReturn("Erro! Pagamento não encontrado", 0);
        }

        if ($this->pagamento->deleta()) {
            return msgReturn("Sucesso! Pagamento removido", 1);
        }

        return msgReturn("Erro! Não consegui remover pagamento", 0);
    }
}
