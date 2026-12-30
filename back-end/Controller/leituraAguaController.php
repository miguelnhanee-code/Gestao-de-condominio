<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/leituraAguaModel.php");
include_once(__DIR__ . "/facturasController.php");

class LeituraAguaController
{
    private LeituraAgua $leitura;

    public function __construct()
    {
    }

    public function listarLeituraAgua()
    {
        return encode(LeituraAgua::getAll());
    }

    public function encontraLeituraAgua($idLeituraAgua)
    {
        $leitura = LeituraAgua::getLeituraAguaById($idLeituraAgua);
        if ($leitura) {
            return encode($leitura);
        }
    }

    public function criacaoLeituraAgua($leitura)
    {
        $custo = $this->calcularCustoAgua(
            $leitura['idResidencia'],
            $leitura['leitura'],
            $leitura['data_leitura']
        );

        $this->leitura = new LeituraAgua(
            null,
            $leitura['idResidencia'],
            $leitura['data_leitura'],
            $leitura['leitura'],
            $custo
        );

        $idLeituraAgua = $this->leitura->save();

        if ($idLeituraAgua) {
            $factura = new FacturaController();

            if ($factura->criarFacturaAgua($idLeituraAgua, $leitura['idResidencia'], $leitura['data_leitura'], $custo)) {
                return msgReturn("Sucesso! Leitura de água adicionada e factura emitida", 1);
            }

            return msgReturn("Leitura de água adicionada, mas a factura não foi emitida", 1);
        } else {
            return msgReturn("Erro! Não consegui adicionar leitura de água", 0);
        }
    }

    public function edicaoLeituraAgua($idLeituraAgua, $leitura)
    {
        $this->leitura = LeituraAgua::getLeituraAgua($idLeituraAgua);

        if ($this->leitura == null) {
            return msgReturn("Erro! Leitura de água não encontrada", 0);
        }

        $custo = $this->calcularCustoAgua(
            $leitura['idResidencia'],
            $leitura['leitura'],
            $leitura['data_leitura']
        );

        $this->leitura->setIdResidencia($leitura['idResidencia']);
        $this->leitura->setData_leitura($leitura['data_leitura']);
        $this->leitura->setLeitura($leitura['leitura']);
        $this->leitura->setCusto($custo);

        if ($this->leitura->update()) {
            return msgReturn("Sucesso! Leitura de água actualizada", 1);
        } else {
            return msgReturn("Erro! Não consegui actualizar leitura de água", 0);
        }
    }

    public function remocaoLeituraAgua($idLeituraAgua)
    {
        $this->leitura = LeituraAgua::getLeituraAgua($idLeituraAgua);

        if ($this->leitura == null) {
            return msgReturn("Erro! Leitura de água não encontrada", 0);
        }

        if ($this->leitura->deleta()) {
            return msgReturn("Sucesso! Leitura de água removida", 1);
        } else {
            return msgReturn("Erro! Não consegui remover leitura de água", 0);
        }
    }

    public function calcularCustoAgua($idResidencia, $leituraAtual, $dataLeitura)
    {
        $leituraAnterior = (float) LeituraAgua::getLeituraAnterior($idResidencia, $dataLeitura);
        $consumo = (float) $leituraAtual - $leituraAnterior;
        return $consumo > 0 ? $consumo * 50 : 0;
    }
}