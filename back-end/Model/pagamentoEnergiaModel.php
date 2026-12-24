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
            SELECT * FROM leitura_energia
            WHERE idLeituraEnergia={$id}
        ");

        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            return new PagamentoEnergia(
                $dados['idLeituraEnergia'],
                $dados['idResidencia'],
                $dados['data_leitura'],
                $dados['valorGasto'],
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
            SELECT * FROM leitura_energia
            WHERE idResidencia={$idResidencia}
            ORDER BY data_leitura DESC
        ");

        if ($banco->nrLinhas($resultado) > 0) {
            while ($dados = $banco->fetch_assoc($resultado)) {
                $pagamento = new PagamentoEnergia(
                    $dados['idLeituraEnergia'],
                    $dados['idResidencia'],
                    $dados['data_leitura'],
                    $dados['valorGasto'],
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
            INSERT INTO leitura_energia
                (idResidencia, data_leitura, valorGasto, consumo)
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
            UPDATE leitura_energia SET
                idResidencia='{$this->getIdResidencia()}',
                data_leitura='{$this->getDataPagamento()}',
                valorGasto='{$this->getValor()}',
                consumo='{$this->getConsumo()}'
            WHERE idLeituraEnergia={$this->getIdPagamentoEnergia()}
        ");

        return $resultado;
    }

    public function deleta()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            DELETE FROM leitura_energia
            WHERE idLeituraEnergia={$this->getIdPagamentoEnergia()}
        ");

        return $resultado;
    }

    public static function getAll()
    {
        $banco = new MySQL("gestaocondominio");

        $pagamentos = array();

        $resultado = $banco->consulta("SELECT * FROM leitura_energia");

        if ($banco->nrLinhas($resultado) > 0) {
            while ($dados = $banco->fetch_assoc($resultado)) {
                $pagamento = new PagamentoEnergia(
                    $dados['idLeituraEnergia'],
                    $dados['idResidencia'],
                    $dados['data_leitura'],
                    $dados['valorGasto'],
                    $dados['consumo']
                );

                array_push($pagamentos, get_object_vars($pagamento));
            }
        }

        return $pagamentos;
    }
}
