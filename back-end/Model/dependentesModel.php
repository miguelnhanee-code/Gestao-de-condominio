
<?php

class Dependente
{
    private $idDependente;
    private $idUtilizador;
    private $nome;
    private $parentesco;
    private $numero_bi;

    private MySQL $banco;

    public function __construct($idDependente, $idUtilizador, $nome, $parentesco, $numero_bi)
    {
        $this->idDependente = $idDependente;
        $this->idUtilizador = $idUtilizador;
        $this->nome = $nome;
        $this->parentesco = $parentesco;
        $this->numero_bi = $numero_bi;
    }

    public function getIdDependente()
    {
        return $this->idDependente;
    }

    public function setIdDependente($idDependente)
    {
        $this->idDependente = $idDependente;
    }

    public function getIdUtilizador()
    {
        return $this->idUtilizador;
    }

    public function setIdUtilizador($idUtilizador)
    {
        $this->idUtilizador = $idUtilizador;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function getParentesco()
    {
        return $this->parentesco;
    }

    public function setParentesco($parentesco)
    {
        $this->parentesco = $parentesco;
    }

    public function getNumeroBi()
    {
        return $this->numero_bi;
    }

    public function setNumeroBi($numero_bi)
    {
        $this->numero_bi = $numero_bi;
    }

    public static function getDependente($id)
    {
        $banco = new MySQL("gestaocondominio");

        $resultado = $banco->consulta("
            SELECT * FROM dependente
            WHERE idDependente={$id}
        ");

        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            $dependente = new Dependente(
                $dados['idDependente'],
                $dados['idUtilizador'],
                $dados['nome'],
                $dados['parentesco'],
                $dados['numero_bi']
            );

            return $dependente;
        }
    }

    public static function getDependenteById($id)
    {
        $banco = new MySQL("gestaocondominio");

        $resultado = $banco->consulta("
            SELECT * FROM dependente
            WHERE idDependente={$id}
        ");

        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            $dependente = new Dependente(
                $dados['idDependente'],
                $dados['idUtilizador'],
                $dados['nome'],
                $dados['parentesco'],
                $dados['numero_bi']
            );

            return get_object_vars($dependente);
        }
    }

    public function save()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            INSERT INTO dependente
            (idUtilizador, nome, parentesco, numero_bi)
            VALUES (
                '{$this->getIdUtilizador()}',
                '{$this->getNome()}',
                '{$this->getParentesco()}',
                '{$this->getNumeroBi()}'
            )
        ");

        return $resultado;
    }

    public function update()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            UPDATE dependente SET
                idUtilizador='{$this->getIdUtilizador()}',
                nome='{$this->getNome()}',
                parentesco='{$this->getParentesco()}',
                numero_bi='{$this->getNumeroBi()}'
            WHERE idDependente={$this->getIdDependente()}
        ");

        return $resultado;
    }

    public function deleta()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            DELETE FROM dependente
            WHERE idDependente={$this->getIdDependente()}
        ");

        return $resultado;
    }

    public static function getAll()
    {
        $banco = new MySQL("gestaocondominio");

        $dependentes = array();

        $resultado = $banco->consulta("SELECT * FROM dependente");

        if ($banco->nrLinhas($resultado) > 0) {
            while ($dados = $banco->fetch_assoc($resultado)) {
                $dependente = new Dependente(
                    $dados['idDependente'],
                    $dados['idUtilizador'],
                    $dados['nome'],
                    $dados['parentesco'],
                    $dados['numero_bi']
                );

                array_push($dependentes, get_object_vars($dependente));
            }
        }

        return $dependentes;
    }
}
