<?php

class Factura
{
    private $idFactura;
    private $idArrendamento;
    private $idLeituraAgua;
    private $mes_referencia;
    private $data_vencimento;
    private $tipo;
    private $data_emissao;
    private $valor;
    private $estado;
    private MySQL $banco;

    public function __construct($idFactura, $idArrendamento, $idLeituraAgua, $mes_referencia, $data_vencimento, $tipo, $data_emissao, $valor, $estado)
    {
        $this->idFactura = $idFactura;
        $this->idArrendamento = $idArrendamento;
        $this->idLeituraAgua = $idLeituraAgua;
        $this->mes_referencia = $mes_referencia;
        $this->data_vencimento = $data_vencimento;
        $this->tipo = $tipo;
        $this->data_emissao = $data_emissao;
        $this->valor = $valor;
        $this->estado = $estado;
    }

    public function getIdFactura()
    {
        return $this->idFactura;
    }

    public function setIdFactura($idFactura)
    {
        $this->idFactura = $idFactura;
    }

    public function getIdArrendamento()
    {
        return $this->idArrendamento;
    }

    public function setIdArrendamento($idArrendamento)
    {
        $this->idArrendamento = $idArrendamento;
    }

    public function getIdLeituraAgua()
    {
        return $this->idLeituraAgua;
    }

    public function setIdLeituraAgua($idLeituraAgua)
    {
        $this->idLeituraAgua = $idLeituraAgua;
    }

    public function getMes_referencia()
    {
        return $this->mes_referencia;
    }

    public function setMes_referencia($mes_referencia)
    {
        $this->mes_referencia = $mes_referencia;
    }

    public function getData_vencimento()
    {
        return $this->data_vencimento;
    }

    public function setData_vencimento($data_vencimento)
    {
        $this->data_vencimento = $data_vencimento;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
    }

    public function getData_emissao()
    {
        return $this->data_emissao;
    }

    public function setData_emissao($data_emissao)
    {
        $this->data_emissao = $data_emissao;
    }

    public function getValor()
    {
        return $this->valor;
    }

    public function setValor($valor)
    {
        $this->valor = $valor;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    public static function getFactura($id)
    {
        $banco = new MySQL("gestaocondominio");
        $resultado = $banco->consulta("SELECT * FROM factura WHERE idFactura={$id}");
        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            $factura = new Factura(
                $dados['idFactura'],
                $dados['idArrendamento'],
                $dados['idLeituraAgua'],
                $dados['mes_referencia'],
                $dados['data_vencimento'],
                $dados['tipo'],
                $dados['data_emissao'],
                $dados['valor'],
                $dados['estado']
            );
            return $factura;
        }
    }

    public static function getFacturaById($id)
    {
        $banco = new MySQL("gestaocondominio");
        $resultado = $banco->consulta("SELECT * FROM factura WHERE idFactura={$id}");
        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            $factura = new Factura(
                $dados['idFactura'],
                $dados['idArrendamento'],
                $dados['idLeituraAgua'],
                $dados['mes_referencia'],
                $dados['data_vencimento'],
                $dados['tipo'],
                $dados['data_emissao'],
                $dados['valor'],
                $dados['estado']
            );

            return get_object_vars($factura);
        }
    }

    public function save()
    {
        $this->banco = new MySQL("gestaocondominio");
        $resultado = $this->banco->consulta("
            INSERT INTO factura
            (idArrendamento, idLeituraAgua, mes_referencia,
            data_vencimento, tipo, data_emissao, valor, estado)
            VALUES (
                '{$this->getIdArrendamento()}',
                NULLIF('{$this->getIdLeituraAgua()}', ''),
                '{$this->getMes_referencia()}',
                '{$this->getData_vencimento()}',
                '{$this->getTipo()}',
                '{$this->getData_emissao()}',
                '{$this->getValor()}',
                '{$this->getEstado()}'
            )
        ");
        return $resultado ? $this->banco->idInserido() : false;
    }

    public function update()
    {
        $this->banco = new MySQL("gestaocondominio");
        $resultado = $this->banco->consulta("
            UPDATE factura SET
                idArrendamento='{$this->getIdArrendamento()}',
                idLeituraAgua=NULLIF('{$this->getIdLeituraAgua()}', ''),
                mes_referencia='{$this->getMes_referencia()}',
                data_vencimento='{$this->getData_vencimento()}',
                tipo='{$this->getTipo()}',
                data_emissao='{$this->getData_emissao()}',
                valor='{$this->getValor()}',
                estado='{$this->getEstado()}'
            WHERE idFactura={$this->getIdFactura()}
        ");
        return $resultado;
    }

    public function deleta()
    {
        $this->banco = new MySQL("gestaocondominio");
        $resultado = $this->banco->consulta("
            DELETE FROM factura
            WHERE idFactura={$this->getIdFactura()}
        ");
        return $resultado;
    }

    public static function getAll()
    {
        $banco = new MySQL("gestaocondominio");
        $facturas = array();
        $resultado = $banco->consulta("SELECT * FROM factura");

        if ($banco->nrLinhas($resultado) > 0) {
            while ($dados = $banco->fetch_assoc($resultado)) {

                $factura = new Factura(
                    $dados['idFactura'],
                    $dados['idArrendamento'],
                    $dados['idLeituraAgua'],
                    $dados['mes_referencia'],
                    $dados['data_vencimento'],
                    $dados['tipo'],
                    $dados['data_emissao'],
                    $dados['valor'],
                    $dados['estado']
                );
                array_push($facturas, get_object_vars($factura));
            }
        }
        return $facturas;
    }
}