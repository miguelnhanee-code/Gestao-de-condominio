<?php
class LeituraAgua
{
    private $idLeituraAgua;
    private $idResidencia;
    private $data_leitura;
    private $leitura;
    private $custo;

    private MySQL $banco;

    public function __construct($idLeituraAgua, $idResidencia, $data_leitura, $leitura, $custo)
    {
        $this->idLeituraAgua = $idLeituraAgua;
        $this->idResidencia = $idResidencia;
        $this->data_leitura = $data_leitura;
        $this->leitura = $leitura;
        $this->custo = $custo;
    }

    public function getIdLeituraAgua()
    {
        return $this->idLeituraAgua;
    }

    public function setIdLeituraAgua($idLeituraAgua)
    {
        $this->idLeituraAgua = $idLeituraAgua;
    }

    public function getIdResidencia()
    {
        return $this->idResidencia;
    }

    public function setIdResidencia($idResidencia)
    {
        $this->idResidencia = $idResidencia;
    }

    public function getData_leitura()
    {
        return $this->data_leitura;
    }

    public function setData_leitura($data_leitura)
    {
        $this->data_leitura = $data_leitura;
    }

    public function getLeitura()
    {
        return $this->leitura;
    }

    public function setLeitura($leitura)
    {
        $this->leitura = $leitura;
    }

    public function getCusto()
    {
        return $this->custo;
    }

    public function setCusto($custo)
    {
        $this->custo = $custo;
    }

    public static function getLeituraAgua($id)
    {
        $banco = new MySQL("gestaocondominio");

        $resultado = $banco->consulta("
            SELECT * FROM leitura_agua
            WHERE idLeituraAgua={$id}
        ");

        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            $leitura = new LeituraAgua(
                $dados['idLeituraAgua'],
                $dados['idResidencia'],
                $dados['data_leitura'],
                $dados['leitura'],
                $dados['custo']
            );

            return $leitura;
        }
    }

    public static function getLeituraAguaById($id)
    {
        $banco = new MySQL("gestaocondominio");

        $resultado = $banco->consulta("
            SELECT * FROM leitura_agua
            WHERE idLeituraAgua={$id}
        ");

        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            $leitura = new LeituraAgua(
                $dados['idLeituraAgua'],
                $dados['idResidencia'],
                $dados['data_leitura'],
                $dados['leitura'],
                $dados['custo']
            );

            return get_object_vars($leitura);
        }
    }

    public static function getLeituraAnterior($idResidencia, $dataLeitura)
    {
        $banco = new MySQL("gestaocondominio");

        $resultado = $banco->consulta("
            SELECT leitura FROM leitura_agua
            WHERE idResidencia={$idResidencia}
            AND data_leitura < '{$dataLeitura}'
            ORDER BY data_leitura DESC, idLeituraAgua DESC
            LIMIT 1
        ");

        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);
            return $dados['leitura'];
        }

        return 0;
    }

    public function save()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            INSERT INTO leitura_agua
            (idResidencia, data_leitura, leitura, custo)
            VALUES (
                '{$this->getIdResidencia()}',
                '{$this->getData_leitura()}',
                '{$this->getLeitura()}',
                '{$this->getCusto()}'
            )
        ");

        return $resultado ? $this->banco->idInserido() : false;
    }

    public function update()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            UPDATE leitura_agua SET
                idResidencia='{$this->getIdResidencia()}',
                data_leitura='{$this->getData_leitura()}',
                leitura='{$this->getLeitura()}',
                custo='{$this->getCusto()}'
            WHERE idLeituraAgua={$this->getIdLeituraAgua()}
        ");

        return $resultado;
    }

    public function deleta()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            DELETE FROM leitura_agua
            WHERE idLeituraAgua={$this->getIdLeituraAgua()}
        ");

        return $resultado;
    }

    public static function getAll()
    {
        $banco = new MySQL("gestaocondominio");

        $leituras = array();

        $resultado = $banco->consulta("SELECT * FROM leitura_agua");

        if ($banco->nrLinhas($resultado) > 0) {
            while ($dados = $banco->fetch_assoc($resultado)) {
                $leitura = new LeituraAgua(
                    $dados['idLeituraAgua'],
                    $dados['idResidencia'],
                    $dados['data_leitura'],
                    $dados['leitura'],
                    $dados['custo']
                );

                array_push($leituras, get_object_vars($leitura));
            }
        }

        return $leituras;
    }
}