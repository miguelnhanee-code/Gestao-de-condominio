<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/arrendamentoModel.php");
include_once(__DIR__ . "/../Model/residenciaModel.php");
include_once(__DIR__ . "/../Model/facturaModel.php");
include_once(__DIR__ . "/../Model/pagamentoModel.php");

class ArrendamentoController
{
    private Arrendamento $arrendamento;

    public function __construct()
    {
    }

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
            null,
            $arrendamento['idUtilizador'],
            $arrendamento['idResidencia'],
            $arrendamento['data_arrendamento'],
            $arrendamento['estado']
        );

        if ($this->arrendamento->save()) {
            return msgReturn("Sucesso! Arrendamento adicionado", 1);
        } else {
            return msgReturn("Erro! Não consegui adicionar arrendamento", 0);
        }
    }

    public function arrendarResidencia($dados)
    {
        $idUtilizador = (int) $dados['idUtilizador'];
        $idResidencia = (int) $dados['idResidencia'];
        $residencia = Residencia::getResidenciaById($idResidencia);

        if (!$residencia) {
            return msgReturn("Residência não encontrada", 0);
        }

        if (Arrendamento::verificarAtivo($idUtilizador)) {
            return msgReturn("Já tem um arrendamento activo", 0);
        }

        if (Arrendamento::verificarResidenciaAtiva($idResidencia)) {
            return msgReturn("Esta residência já se encontra arrendada", 0);
        }

        if ((float) $dados['valor-pagamento'] != (float) $residencia['valorMensal']) {
            return msgReturn("O valor deve ser igual à renda mensal: " . $residencia['valorMensal'] . " MT", 0);
        }

        $hoje = date('Y-m-d');

        $arrendamento = new Arrendamento(null, $idUtilizador, $idResidencia, $hoje, 'Ativo');
        $idArrendamento = $arrendamento->save();

        if (!$idArrendamento) {
            return msgReturn("Erro! Não consegui registar o arrendamento", 0);
        }

        $factura = new Factura(null, $idArrendamento, null, date('n'), $hoje, 'Renda', $hoje, $residencia['valorMensal'], 'Paga');
        $idFactura = $factura->save();

        $pagamento = new Pagamento(null, $idFactura, $dados['metodo-pagamento'], $residencia['valorMensal'], $hoje, 'Pago', $dados['telefone'], '', '');

        if ($idFactura && $pagamento->save()) {
            return msgReturn("Sucesso! Pagamento efectuado e residência arrendada", 1);
        }

        return msgReturn("Arrendamento registado, mas o pagamento falhou", 0);
    }

    public function edicaoArrendamento($idArrendamento, $arrendamento)
    {
        $this->arrendamento = Arrendamento::getArrendamento($idArrendamento);

        if ($this->arrendamento == null) {
            return msgReturn("Erro! Arrendamento não encontrado", 0);
        }

        if (Arrendamento::verificarResidenciaAtiva($this->arrendamento->getIdResidencia(), $idArrendamento)) {
            return msgReturn("Esta residência já se encontra arrendada", 0);
        }

        $this->arrendamento->setData_arrendamento($arrendamento['data_arrendamento']);
        $this->arrendamento->setEstado($arrendamento['estado']);

        if ($this->arrendamento->update()) {
            return msgReturn("Sucesso! Arrendamento actualizado", 1);
        } else {
            return msgReturn("Erro! Não consegui actualizar arrendamento", 0);
        }
    }

    public function remocaoArrendamento($idArrendamento)
    {
        $this->arrendamento = Arrendamento::getArrendamento($idArrendamento);

        if ($this->arrendamento == null) {
            return msgReturn("Erro! Arrendamento não encontrado", 0);
        }

        if ($this->arrendamento->deleta()) {
            return msgReturn("Sucesso! Arrendamento removido", 1);
        } else {
            return msgReturn("Erro! Não consegui remover arrendamento", 0);
        }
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