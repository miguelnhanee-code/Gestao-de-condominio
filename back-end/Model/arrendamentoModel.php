<?php

class Arrendamento
{
    private $idArrendamento;
    private $idUtilizador;
    private $idResidencia;
    private $data_arrendamento;
    private $estado;

    private MySQL $banco;

    public function __construct($idArrendamento, $idUtilizador, $idResidencia, $data_arrendamento, $estado)
    {
        $this->idArrendamento = $idArrendamento;
        $this->idUtilizador = $idUtilizador;
        $this->idResidencia = $idResidencia;
        $this->data_arrendamento = $data_arrendamento;
        $this->estado = $estado;
    }

    public function getIdArrendamento()
    {
        return $this->idArrendamento;
    }

    public function setIdArrendamento($idArrendamento)
    {
        $this->idArrendamento = $idArrendamento;
    }

    public function getIdUtilizador()
    {
        return $this->idUtilizador;
    }

    public function setIdUtilizador($idUtilizador)
    {
        $this->idUtilizador = $idUtilizador;
    }

    public function getIdResidencia()
    {
        return $this->idResidencia;
    }

    public function setIdResidencia($idResidencia)
    {
        $this->idResidencia = $idResidencia;
    }

    public function getData_arrendamento()
    {
        return $this->data_arrendamento;
    }

    public function setData_arrendamento($data_arrendamento)
    {
        $this->data_arrendamento = $data_arrendamento;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    public static function getArrendamento($id)
    {
        $banco = new MySQL("gestaocondominio");

        $resultado = $banco->consulta("
            SELECT * FROM arrendamento
            WHERE idArrendamento={$id}
        ");

        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            $arrendamento = new Arrendamento(
                $dados['idArrendamento'],
                $dados['idUtilizador'],
                $dados['idResidencia'],
                $dados['data_arrendamento'],
                $dados['estado']
            );

            return $arrendamento;
        }
    }

    public static function getArrendamentoById($id)
    {
        $banco = new MySQL("gestaocondominio");

        $resultado = $banco->consulta("
            SELECT * FROM arrendamento
            WHERE idArrendamento={$id}
        ");

        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            $arrendamento = new Arrendamento(
                $dados['idArrendamento'],
                $dados['idUtilizador'],
                $dados['idResidencia'],
                $dados['data_arrendamento'],
                $dados['estado']
            );

            return get_object_vars($arrendamento);
        }
    }

    public static function getArrendamentoAtivo($idUtilizador)
    {
        $banco = new MySQL("gestaocondominio");

        $resultado = $banco->consulta("
            SELECT * FROM arrendamento
            WHERE idUtilizador={$idUtilizador}
            AND estado='Ativo'
            LIMIT 1
        ");

        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            $arrendamento = new Arrendamento(
                $dados['idArrendamento'],
                $dados['idUtilizador'],
                $dados['idResidencia'],
                $dados['data_arrendamento'],
                $dados['estado']
            );

            return $arrendamento;
        }
    }

    public static function verificarAtivo($idUtilizador)
    {
        $banco = new MySQL("gestaocondominio");

        $resultado = $banco->consulta("
            SELECT idArrendamento FROM arrendamento
            WHERE idUtilizador={$idUtilizador}
            AND estado='Ativo'
        ");

        return $banco->nrLinhas($resultado) > 0;
    }

    public static function verificarResidenciaAtiva($idResidencia, $idArrendamento = null)
    {
        $banco = new MySQL("gestaocondominio");

        $sql = "
            SELECT idArrendamento FROM arrendamento
            WHERE idResidencia={$idResidencia}
            AND estado='Ativo'
        ";

        if ($idArrendamento != null) {
            $sql .= " AND idArrendamento != {$idArrendamento}";
        }

        $resultado = $banco->consulta($sql);

        return $banco->nrLinhas($resultado) > 0;
    }

    public function save()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            INSERT INTO arrendamento
            (idUtilizador, idResidencia, data_arrendamento, estado)
            VALUES (
                '{$this->getIdUtilizador()}',
                '{$this->getIdResidencia()}',
                '{$this->getData_arrendamento()}',
                '{$this->getEstado()}'
            )
        ");

        return $resultado ? $this->banco->idInserido() : false;
    }

    public function update()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            UPDATE arrendamento SET
                idUtilizador='{$this->getIdUtilizador()}',
                idResidencia='{$this->getIdResidencia()}',
                data_arrendamento='{$this->getData_arrendamento()}',
                estado='{$this->getEstado()}'
            WHERE idArrendamento={$this->getIdArrendamento()}
        ");

        return $resultado;
    }

    public function deleta()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            DELETE FROM arrendamento
            WHERE idArrendamento={$this->getIdArrendamento()}
        ");

        return $resultado;
    }

    public static function getAll()
    {
        $banco = new MySQL("gestaocondominio");
        $arrendamentos = array();
        $resultado = $banco->consulta("SELECT * FROM arrendamento");
        if ($banco->nrLinhas($resultado) > 0) {
            while ($dados = $banco->fetch_assoc($resultado)) {
                $arrendamento = new Arrendamento(
                    $dados['idArrendamento'],
                    $dados['idUtilizador'],
                    $dados['idResidencia'],
                    $dados['data_arrendamento'],
                    $dados['estado']
                );
                array_push($arrendamentos, get_object_vars($arrendamento));
            }
        }
        return $arrendamentos;
    }
}