<?php
class Residencia
{
    private $idResidencia;
    private $tipologia;
    private $descricao;
    private $valorMensal;
    private $contadorAgua;
    private $foto;
    private $estado;

    private MySQL $banco;

    public function __construct($idResidencia, $tipologia, $descricao, $valorMensal, $contadorAgua, $foto, $estado)
    {
        $this->idResidencia = $idResidencia;
        $this->tipologia = $tipologia;
        $this->descricao = $descricao;
        $this->valorMensal = $valorMensal;
        $this->contadorAgua = $contadorAgua;
        $this->foto = $foto;
        $this->estado = $estado;
    }

    public function getIdResidencia()
    {
        return $this->idResidencia;
    }

    public function setIdResidencia($idResidencia)
    {
        $this->idResidencia = $idResidencia;
    }

    public function getTipologia()
    {
        return $this->tipologia;
    }

    public function setTipologia($tipologia)
    {
        $this->tipologia = $tipologia;
    }

    public function getDescricao()
    {
        return $this->descricao;
    }

    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
    }

    public function getValorMensal()
    {
        return $this->valorMensal;
    }

    public function setValorMensal($valorMensal)
    {
        $this->valorMensal = $valorMensal;
    }

    public function getContadorAgua()
    {
        return $this->contadorAgua;
    }

    public function setContadorAgua($contadorAgua)
    {
        $this->contadorAgua = $contadorAgua;
    }

    public function getFoto()
    {
        return $this->foto;
    }

    public function setFoto($foto)
    {
        $this->foto = $foto;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    public static function getResidencia($id)
    {
        $banco = new MySQL("gestaocondominio");

        $resultado = $banco->consulta("
            SELECT * FROM residencia
            WHERE idResidencia={$id}
        ");

        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            return new Residencia(
                $dados['idResidencia'],
                $dados['tipologia'],
                $dados['descricao'],
                $dados['valor_mensal'],
                $dados['contador_agua'],
                $dados['foto'],
                $dados['estado']
            );
        }
    }

    public static function getResidenciaById($id)
    {
        $residencia = self::getResidencia($id);

        if ($residencia != null) {
            return get_object_vars($residencia);
        }
    }

    public static function getAll()
    {
        $banco = new MySQL("gestaocondominio");

        $residencias = array();

        $resultado = $banco->consulta("SELECT * FROM residencia");

        if ($banco->nrLinhas($resultado) > 0) {
            while ($dados = $banco->fetch_assoc($resultado)) {
                $residencia = new Residencia(
                    $dados['idResidencia'],
                    $dados['tipologia'],
                    $dados['descricao'],
                    $dados['valor_mensal'],
                    $dados['contador_agua'],
                    $dados['foto'],
                    $dados['estado']
                );

                array_push($residencias, get_object_vars($residencia));
            }
        }

        return $residencias;
    }

    public static function getImagens($idResidencia)
    {
        $banco = new MySQL("gestaocondominio");

        $imagens = array();

        $resultado = $banco->consulta("
            SELECT caminhoImagem FROM imagem_residencia
            WHERE idResidencia={$idResidencia}
            ORDER BY ordem
        ");

        if ($banco->nrLinhas($resultado) > 0) {
            while ($dados = $banco->fetch_assoc($resultado)) {
                array_push($imagens, $dados['caminhoImagem']);
            }
        }

        return $imagens;
    }

    public static function guardarImagemResidencia($idResidencia, $caminho, $ordem)
    {
        $banco = new MySQL("gestaocondominio");

        $resultado = $banco->consulta("
            INSERT INTO imagem_residencia (idResidencia, caminhoImagem, ordem)
            VALUES ('{$idResidencia}', '{$caminho}', '{$ordem}')
        ");

        return $resultado;
    }

    public function save()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            INSERT INTO residencia
            (tipologia, descricao, valor_mensal, contador_agua, foto, estado)
            VALUES (
                '{$this->getTipologia()}',
                '{$this->getDescricao()}',
                '{$this->getValorMensal()}',
                '{$this->getContadorAgua()}',
                '{$this->getFoto()}',
                '{$this->getEstado()}'
            )
        ");

        if ($resultado) {
            return $this->banco->idInserido();
        } else {
            return false;
        }
    }

    public function update()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            UPDATE residencia SET
                tipologia='{$this->getTipologia()}',
                descricao='{$this->getDescricao()}',
                valor_mensal='{$this->getValorMensal()}',
                contador_agua='{$this->getContadorAgua()}',
                foto='{$this->getFoto()}',
                estado='{$this->getEstado()}'
            WHERE idResidencia={$this->getIdResidencia()}
        ");

        return $resultado;
    }

    public function delete()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            DELETE FROM residencia
            WHERE idResidencia={$this->getIdResidencia()}
        ");

        return $resultado;
    }
}
