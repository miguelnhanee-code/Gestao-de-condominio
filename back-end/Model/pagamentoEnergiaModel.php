
<?php

class PagamentoEnergia
{
    private $idPagamentoEnergia;
    private $idResidencia;
    private $dataPagamento;
    private $valor;
    private $consumo;

    private MySQL $banco;

    public function __construct($idPagamentoEnergia, $idResidencia, $dataPagamento, $valor, $consumo)
    {
        $this->idPagamentoEnergia = $idPagamentoEnergia;
        $this->idResidencia = $idResidencia;
        $this->dataPagamento = $dataPagamento;
        $this->valor = $valor;
        $this->consumo = $consumo;
    }

    public function getIdPagamentoEnergia()
    {
        return $this->idPagamentoEnergia;
    }

    public function setIdPagamentoEnergia($idPagamentoEnergia)
    {
        $this->idPagamentoEnergia = $idPagamentoEnergia;
    }

    public function getIdResidencia()
    {
        return $this->idResidencia;
    }

    public function setIdResidencia($idResidencia)
    {
        $this->idResidencia = $idResidencia;
    }

    public function getDataPagamento()
    {
        return $this->dataPagamento;
    }

    public function setDataPagamento($dataPagamento)
    {
        $this->dataPagamento = $dataPagamento;
    }

    public function getValor()
    {
        return $this->valor;
    }

    public function setValor($valor)
    {
        $this->valor = $valor;
    }

    public function getConsumo()
    {
        return $this->consumo;
    }

    public function setConsumo($consumo)
    {
        $this->consumo = $consumo;
    }

    public static function getPagamentoEnergia($id)
    {
        $banco = new MySQL("gestaocondominio");

        $resultado = $banco->consulta("
            SELECT * FROM pagamento_energia
            WHERE idPagamentoEnergia={$id}
        ");

        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            return new PagamentoEnergia(
                $dados['idPagamentoEnergia'],
                $dados['idResidencia'],
                $dados['data_pagamento'],
                $dados['valor'],
                $dados['consumo']
            );
        }
    }

    public static function getPagamentoEnergiaById($id)
    {
        $pagamento = self::getPagamentoEnergia($id);

        if ($pagamento != null) {
            return get_object_vars($pagamento);
        }
    }

    public static function getByResidencia($idResidencia)
    {
        $banco = new MySQL("gestaocondominio");

        $pagamentos = array();

        $resultado = $banco->consulta("
            SELECT * FROM pagamento_energia
            WHERE idResidencia={$idResidencia}
            ORDER BY data_pagamento DESC
        ");

        if ($banco->nrLinhas($resultado) > 0) {
            while ($dados = $banco->fetch_assoc($resultado)) {
                $pagamento = new PagamentoEnergia(
                    $dados['idPagamentoEnergia'],
                    $dados['idResidencia'],
                    $dados['data_pagamento'],
                    $dados['valor'],
                    $dados['consumo']
                );

                array_push($pagamentos, get_object_vars($pagamento));
            }
        }

        return $pagamentos;
    }

    public function save()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            INSERT INTO pagamento_energia
                (idResidencia, data_pagamento, valor, consumo)
            VALUES (
                '{$this->getIdResidencia()}',
                '{$this->getDataPagamento()}',
                '{$this->getValor()}',
                '{$this->getConsumo()}'
            )
        ");

        return $resultado;
    }

    public function update()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            UPDATE pagamento_energia SET
                idResidencia='{$this->getIdResidencia()}',
                data_pagamento='{$this->getDataPagamento()}',
                valor='{$this->getValor()}',
                consumo='{$this->getConsumo()}'
            WHERE idPagamentoEnergia={$this->getIdPagamentoEnergia()}
        ");

        return $resultado;
    }

    public function deleta()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            DELETE FROM pagamento_energia
            WHERE idPagamentoEnergia={$this->getIdPagamentoEnergia()}
        ");

        return $resultado;
    }

    public static function getAll()
    {
        $banco = new MySQL("gestaocondominio");

        $pagamentos = array();

        $resultado = $banco->consulta("SELECT * FROM pagamento_energia");

        if ($banco->nrLinhas($resultado) > 0) {
            while ($dados = $banco->fetch_assoc($resultado)) {
                $pagamento = new PagamentoEnergia(
                    $dados['idPagamentoEnergia'],
                    $dados['idResidencia'],
                    $dados['data_pagamento'],
                    $dados['valor'],
                    $dados['consumo']
                );

                array_push($pagamentos, get_object_vars($pagamento));
            }
        }

        return $pagamentos;
    }
}
