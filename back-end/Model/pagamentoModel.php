<?php
class Pagamento
{
    private $idPagamento;
    private $idFactura;
    private $metodo;
    private $valor;
    private $data_pagamento;
    private $estado;
    private $telefone;
    private $referencia;
    private $transacao;
    private MySQL $banco;

    public function __construct($idPagamento, $idFactura, $metodo, $valor, $data_pagamento, $estado, $telefone, $referencia, $transacao)
    {
        $this->idPagamento = $idPagamento;
        $this->idFactura = $idFactura;
        $this->metodo = $metodo;
        $this->valor = $valor;
        $this->data_pagamento = $data_pagamento;
        $this->estado = $estado;
        $this->telefone = $telefone;
        $this->referencia = $referencia;
        $this->transacao = $transacao;
    }

    public function getIdPagamento()
    {
        return $this->idPagamento;
    }

    public function setIdPagamento($idPagamento)
    {
        $this->idPagamento = $idPagamento;
    }

    public function getIdFactura()
    {
        return $this->idFactura;
    }

    public function setIdFactura($idFactura)
    {
        $this->idFactura = $idFactura;
    }

    public function getMetodo()
    {
        return $this->metodo;
    }

    public function setMetodo($metodo)
    {
        $this->metodo = $metodo;
    }

    public function getValor()
    {
        return $this->valor;
    }

    public function setValor($valor)
    {
        $this->valor = $valor;
    }

    public function getData_pagamento()
    {
        return $this->data_pagamento;
    }

    public function setData_pagamento($data_pagamento)
    {
        $this->data_pagamento = $data_pagamento;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    public function getTelefone()
    {
        return $this->telefone;
    }

    public function setTelefone($telefone)
    {
        $this->telefone = $telefone;
    }

    public function getReferencia()
    {
        return $this->referencia;
    }

    public function setReferencia($referencia)
    {
        $this->referencia = $referencia;
    }

    public function getTransacao()
    {
        return $this->transacao;
    }

    public function setTransacao($transacao)
    {
        $this->transacao = $transacao;
    }

    public static function getPagamento($id)
    {
        $banco = new MySQL("gestaocondominio");
        $resultado = $banco->consulta("SELECT * FROM pagamento WHERE idPagamento={$id}");
        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            $pagamento = new Pagamento(
                $dados['idPagamento'],
                $dados['idFactura'],
                $dados['metodo'],
                $dados['valor'],
                $dados['data_pagamento'],
                $dados['estado'],
                $dados['telefone'],
                $dados['referencia'],
                $dados['transacao']
            );
            return $pagamento;
        }
    }

    public static function getPagamentoById($id)
    {
        $banco = new MySQL("gestaocondominio");
        $resultado = $banco->consulta("SELECT * FROM pagamento WHERE idPagamento={$id}");
        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            $pagamento = new Pagamento(
                $dados['idPagamento'],
                $dados['idFactura'],
                $dados['metodo'],
                $dados['valor'],
                $dados['data_pagamento'],
                $dados['estado'],
                $dados['telefone'],
                $dados['referencia'],
                $dados['transacao']
            );
            return get_object_vars($pagamento);
        }
    }

    public function save()
    {
        $this->banco = new MySQL("gestaocondominio");
        $resultado = $this->banco->consulta("
            INSERT INTO pagamento
            (idFactura, metodo, valor, data_pagamento, estado, telefone, referencia, transacao)
            VALUES (
                NULLIF('{$this->getIdFactura()}', ''),
                '{$this->getMetodo()}',
                '{$this->getValor()}',
                '{$this->getData_pagamento()}',
                '{$this->getEstado()}',
                NULLIF('{$this->getTelefone()}', ''),
                NULLIF('{$this->getReferencia()}', ''),
                NULLIF('{$this->getTransacao()}', '')
            )
        ");
        return $resultado;
    }

    public function update()
    {
        $this->banco = new MySQL("gestaocondominio");
        $resultado = $this->banco->consulta("
            UPDATE pagamento SET
                idFactura=NULLIF('{$this->getIdFactura()}', ''),
                metodo='{$this->getMetodo()}',
                valor='{$this->getValor()}',
                data_pagamento='{$this->getData_pagamento()}',
                estado='{$this->getEstado()}',
                telefone=NULLIF('{$this->getTelefone()}', ''),
                referencia=NULLIF('{$this->getReferencia()}', ''),
                transacao=NULLIF('{$this->getTransacao()}', '')
            WHERE idPagamento={$this->getIdPagamento()}
        ");
        return $resultado;
    }

    public function deleta()
    {
        $this->banco = new MySQL("gestaocondominio");
        $resultado = $this->banco->consulta("
            DELETE FROM pagamento
            WHERE idPagamento={$this->getIdPagamento()}
        ");
        return $resultado;
    }

    public static function getAll()
    {
        $banco = new MySQL("gestaocondominio");
        $pagamentos = array();
        $resultado = $banco->consulta("SELECT * FROM pagamento");
        if ($banco->nrLinhas($resultado) > 0) {
            while ($dados = $banco->fetch_assoc($resultado)) {

                $pagamento = new Pagamento(
                    $dados['idPagamento'],
                    $dados['idFactura'],
                    $dados['metodo'],
                    $dados['valor'],
                    $dados['data_pagamento'],
                    $dados['estado'],
                    $dados['telefone'],
                    $dados['referencia'],
                    $dados['transacao']
                );
                array_push($pagamentos, get_object_vars($pagamento));
            }
        }
        return $pagamentos;
    }
}
