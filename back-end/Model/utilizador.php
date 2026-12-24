
<?php

class Utilizador
{
    private $idUtilizador;
    private $nome;
    private $senha;
    private $nr_bi;
    private $email;
    private $telefone;
    private $estado;
    private $perfil;

    private MySQL $banco;

    public function __construct($idUtilizador, $nome, $senha, $nr_bi, $email, $telefone, $estado, $perfil)
    {
        $this->idUtilizador = $idUtilizador;
        $this->nome = $nome;
        $this->senha = $senha;
        $this->nr_bi = $nr_bi;
        $this->email = $email;
        $this->telefone = $telefone;
        $this->estado = $estado;
        $this->perfil = $perfil;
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

    public function getSenha()
    {
        return $this->senha;
    }

    public function setSenha($senha)
    {
        $this->senha = $senha;
    }

    public function getNr_bi()
    {
        return $this->nr_bi;
    }

    public function setNr_bi($nr_bi)
    {
        $this->nr_bi = $nr_bi;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function getTelefone()
    {
        return $this->telefone;
    }

    public function setTelefone($telefone)
    {
        $this->telefone = $telefone;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    public function getPerfil()
    {
        return $this->perfil;
    }

    public function setPerfil($perfil)
    {
        $this->perfil = $perfil;
    }

    public static function getUtilizador($id)
    {
        $banco = new MySQL("gestaocondominio");

        $resultado = $banco->consulta("
            SELECT * FROM utilizador
            WHERE idUtilizador={$id}
        ");

        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            return new Utilizador(
                $dados['idUtilizador'],
                $dados['nome'],
                $dados['senha'],
                $dados['nr_bi'],
                $dados['email'],
                $dados['telefone'],
                $dados['estado'],
                $dados['perfil']
            );
        }
    }

    public static function getUtilizadorById($id)
    {
        $utilizador = self::getUtilizador($id);

        if ($utilizador != null) {
            return get_object_vars($utilizador);
        }
    }

    public static function getByEmail($email)
    {
        $banco = new MySQL("gestaocondominio");

        $email = $banco->limparValor($email);

        $resultado = $banco->consulta("
            SELECT * FROM utilizador
            WHERE email='{$email}'
            LIMIT 1
        ");

        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            return new Utilizador(
                $dados['idUtilizador'],
                $dados['nome'],
                $dados['senha'],
                $dados['nr_bi'],
                $dados['email'],
                $dados['telefone'],
                $dados['estado'],
                $dados['perfil']
            );
        }
    }

    public static function getAll()
    {
        $banco = new MySQL("gestaocondominio");

        $utilizadores = array();

        $resultado = $banco->consulta("SELECT * FROM utilizador");

        if ($banco->nrLinhas($resultado) > 0) {
            while ($dados = $banco->fetch_assoc($resultado)) {
                $utilizador = new Utilizador(
                    $dados['idUtilizador'],
                    $dados['nome'],
                    $dados['senha'],
                    $dados['nr_bi'],
                    $dados['email'],
                    $dados['telefone'],
                    $dados['estado'],
                    $dados['perfil']
                );

                array_push($utilizadores, get_object_vars($utilizador));
            }
        }

        return $utilizadores;
    }

    public function save()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            INSERT INTO utilizador
            (nome, senha, nr_bi, email, telefone, estado, perfil)
            VALUES (
                '{$this->getNome()}',
                '{$this->getSenha()}',
                '{$this->getNr_bi()}',
                '{$this->getEmail()}',
                '{$this->getTelefone()}',
                '{$this->getEstado()}',
                '{$this->getPerfil()}'
            )
        ");

        return $resultado;
    }

    public function update()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            UPDATE utilizador SET
                nome='{$this->getNome()}',
                senha='{$this->getSenha()}',
                nr_bi='{$this->getNr_bi()}',
                email='{$this->getEmail()}',
                telefone='{$this->getTelefone()}',
                estado='{$this->getEstado()}',
                perfil='{$this->getPerfil()}'
            WHERE idUtilizador={$this->getIdUtilizador()}
        ");

        return $resultado;
    }

    public function deleta()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            DELETE FROM utilizador
            WHERE idUtilizador={$this->getIdUtilizador()}
        ");

        return $resultado;
    }
}
