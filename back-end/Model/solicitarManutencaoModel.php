<?php

class PedidoManutencao
{
    private $idPedidoManutencao;
    private $idUtilizador;
    private $idResidencia;
    private $descricao;
    private $data_pedido;
    private $estado;
    private $idTecnico;
    private $categoria;

    private MySQL $banco;

    public function __construct($idPedidoManutencao, $idUtilizador, $idResidencia, $descricao, $data_pedido, $estado, $idTecnico, $categoria = '')
    {
        $this->idPedidoManutencao = $idPedidoManutencao;
        $this->idUtilizador = $idUtilizador;
        $this->idResidencia = $idResidencia;
        $this->descricao = $descricao;
        $this->data_pedido = $data_pedido;
        $this->estado = $estado;
        $this->idTecnico = $idTecnico;
        $this->categoria = $categoria;
    }

    public function getIdPedidoManutencao()
    {
        return $this->idPedidoManutencao;
    }

    public function setIdPedidoManutencao($idPedidoManutencao)
    {
        $this->idPedidoManutencao = $idPedidoManutencao;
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

    public function getDescricao()
    {
        return $this->descricao;
    }

    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
    }

    public function getData_pedido()
    {
        return $this->data_pedido;
    }

    public function setData_pedido($data_pedido)
    {
        $this->data_pedido = $data_pedido;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    public function getIdTecnico()
    {
        return $this->idTecnico;
    }

    public function setIdTecnico($idTecnico)
    {
        $this->idTecnico = $idTecnico;
    }

    public static function getPedidoManutencao($id)
    {
        $banco = new MySQL("gestaocondominio");
        $resultado = $banco->consulta("
            SELECT * FROM pedido_manutencao
            WHERE idPedidoManutencao={$id}
        ");

        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);
            return new PedidoManutencao(
                $dados['idPedidoManutencao'],
                $dados['idUtilizador'],
                $dados['idResidencia'],
                $dados['descricao'],
                $dados['data_pedido'],
                $dados['estado'],
                $dados['idTecnico'],
                $dados['categoria']
            );
        }
    }

    public static function getPedidoManutencaoById($id)
    {
        $pedido = self::getPedidoManutencao($id);
        if ($pedido != null) {
            return get_object_vars($pedido);
        }
    }

    public static function getAll()
    {
        $banco = new MySQL("gestaocondominio");
        $pedidos = array();
        $resultado = $banco->consulta("SELECT * FROM pedido_manutencao");

        if ($banco->nrLinhas($resultado) > 0) {
            while ($dados = $banco->fetch_assoc($resultado)) {
                $pedido = new PedidoManutencao(
                    $dados['idPedidoManutencao'],
                    $dados['idUtilizador'],
                    $dados['idResidencia'],
                    $dados['descricao'],
                    $dados['data_pedido'],
                    $dados['estado'],
                    $dados['idTecnico'],
                    $dados['categoria']
                );

                array_push($pedidos, get_object_vars($pedido));
            }
        }

        return $pedidos;
    }

    public function save()
    {
        $this->banco = new MySQL("gestaocondominio");
        $idTecnico = $this->getIdTecnico();
        if ($idTecnico === null || $idTecnico === '' || $idTecnico === 0 || $idTecnico === '0') {
            $idTecnico = "NULL";
        } else {
            $idTecnico = "'{$idTecnico}'";
        }
        $resultado = $this->banco->consulta("
            INSERT INTO pedido_manutencao
            (idUtilizador, idResidencia, descricao, data_pedido, estado, idTecnico, categoria)
            VALUES (
                '{$this->getIdUtilizador()}',
                '{$this->getIdResidencia()}',
                '{$this->getDescricao()}',
                '{$this->getData_pedido()}',
                '{$this->getEstado()}',
                {$idTecnico},
                '{$this->categoria}'
            )
        ");

        return $resultado;
    }

    public function update()
    {
        $this->banco = new MySQL("gestaocondominio");
        $idTecnico = $this->getIdTecnico();
        if ($idTecnico === null || $idTecnico === '' || $idTecnico === 0 || $idTecnico === '0') {
            $idTecnico = "NULL";
        } else {
            $idTecnico = "'{$idTecnico}'";
        }
        $resultado = $this->banco->consulta("
            UPDATE pedido_manutencao SET
                idUtilizador='{$this->getIdUtilizador()}',
                idResidencia='{$this->getIdResidencia()}',
                descricao='{$this->getDescricao()}',
                data_pedido='{$this->getData_pedido()}',
                estado='{$this->getEstado()}',
                idTecnico={$idTecnico}
            WHERE idPedidoManutencao={$this->getIdPedidoManutencao()}
        ");

        return $resultado;
    }

    public function delete()
    {
        $this->banco = new MySQL("gestaocondominio");
        $resultado = $this->banco->consulta("
            DELETE FROM pedido_manutencao
            WHERE idPedidoManutencao={$this->getIdPedidoManutencao()}
        ");

        return $resultado;
    }
}