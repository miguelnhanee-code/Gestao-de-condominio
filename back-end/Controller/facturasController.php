<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/facturaModel.php");
include_once(__DIR__ . "/../Model/arrendamentoModel.php");
include_once(__DIR__ . "/../Model/residenciaModel.php");

class FacturaController
{
    private Factura $factura;

    public function __construct() {}

    public function listarFactura()
    {
        return encode(Factura::getAll());
    }

    public function encontraFactura($idFactura)
    {
        $factura = Factura::getFacturaById($idFactura);
        if ($factura) {
            return encode($factura);
        }
    }

    public function criacaoFactura($factura)
    {
        $this->factura = new Factura(
            null,
            $factura['idArrendamento'],
            $factura['idLeituraAgua'],
            $factura['mes_referencia'],
            $factura['data_vencimento'],
            $factura['tipo'],
            $factura['data_emissao'],
            $factura['valor'],
            $factura['estado']
        );

        if ($this->factura->save()) {
            return msgReturn("Sucesso! Factura adicionada", 1);
        }

        return msgReturn("Erro! Não consegui adicionar factura", 0);
    }

    public function criarFacturaAgua($idLeituraAgua, $idResidencia, $dataLeitura, $custo)
    {
        foreach (Arrendamento::getAll() as $arrendamento) {
            if ($arrendamento['idResidencia'] == $idResidencia && $arrendamento['estado'] == 'Ativo') {
                $this->factura = new Factura(
                    null,
                    $arrendamento['idArrendamento'],
                    $idLeituraAgua,
                    date('n', strtotime($dataLeitura)),
                    date('Y-m-d', strtotime('+10 days')),
                    'Água',
                    date('Y-m-d'),
                    $custo,
                    'Pendente'
                );

                return $this->factura->save();
            }
        }

        return false;
    }

    public function gerarRendas()
    {
        $mes = date('n');
        $facturas = Factura::getAll();
        $total = 0;

        foreach (Arrendamento::getAll() as $arrendamento) {
            if ($arrendamento['estado'] != 'Ativo') {
                continue;
            }

            foreach ($facturas as $factura) {
                if ($factura['idArrendamento'] == $arrendamento['idArrendamento']
                    && $factura['tipo'] == 'Renda'
                    && $factura['mes_referencia'] == $mes
                    && date('Y', strtotime($factura['data_emissao'])) == date('Y')) {
                    continue 2;
                }
            }

            $residencia = Residencia::getResidenciaById($arrendamento['idResidencia']);

            $this->factura = new Factura(
                null,
                $arrendamento['idArrendamento'],
                null,
                $mes,
                date('j') <= 10 ? date('Y-m-10') : date('Y-m-d', strtotime('+10 days')),
                'Renda',
                date('Y-m-d'),
                $residencia['valorMensal'],
                'Pendente'
            );

            if ($this->factura->save()) {
                $total++;
            }
        }

        return msgReturn("Rendas geradas: " . $total, 1);
    }

    public function edicaoFactura($idFactura, $factura)
    {
        $this->factura = Factura::getFactura($idFactura);
        if ($this->factura == null) {
            return msgReturn("Erro! Factura não encontrada", 0);
        }

        $this->factura->setIdArrendamento($factura['idArrendamento']);
        $this->factura->setIdLeituraAgua($factura['idLeituraAgua']);
        $this->factura->setMes_referencia($factura['mes_referencia']);
        $this->factura->setData_vencimento($factura['data_vencimento']);
        $this->factura->setTipo($factura['tipo']);
        $this->factura->setData_emissao($factura['data_emissao']);
        $this->factura->setValor($factura['valor']);
        $this->factura->setEstado($factura['estado']);

        if ($this->factura->update()) {
            return msgReturn("Sucesso! Factura actualizada", 1);
        }

        return msgReturn("Erro! Não consegui actualizar factura", 0);
    }

    public function remocaoFactura($idFactura)
    {
        $this->factura = Factura::getFactura($idFactura);
        if ($this->factura == null) {
            return msgReturn("Erro! Factura não encontrada", 0);
        }

        if ($this->factura->deleta()) {
            return msgReturn("Sucesso! Factura removida", 1);
        }

        return msgReturn("Erro! Não consegui remover factura", 0);
    }
}