
<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/utilizador.php");
include_once(__DIR__ . "/sessaoController.php");

class UtilizadorController
{
    private Utilizador $utilizador;

    public function __construct()
    {
    }

    public function listarUtilizador()
    {
        $utilizadores = array();
        $utilizadores = Utilizador::getAll();
        return encode($utilizadores);
    }

    public function encontraUtilizador($idUtilizador)
    {
        $utilizador = Utilizador::getUtilizadorById($idUtilizador);
        if ($utilizador) {
            return encode($utilizador);
        }
    }

    public function criacaoUtilizador($utilizador)
    {
        if (Utilizador::getByEmail($utilizador['email']) !== null) {
            return msgReturn("O utilizador já existe", 0);
        }

        $this->utilizador = new Utilizador(
            null,
            $utilizador['nome'],
            password_hash($utilizador['senha'], PASSWORD_DEFAULT),
            $utilizador['nr_bi'],
            $utilizador['email'],
            $utilizador['telefone'],
            $utilizador['estado'],
            $utilizador['perfil']
        );

        if ($this->utilizador->save()) {
            return msgReturn("Sucesso! Utilizador Adicionado", 1);
        } else {
            return msgReturn("Erro! Não consegui adicionar utilizador", 0);
        }
    }

    public function edicaoUtilizador($idUtilizador, $utilizador)
    {
        $this->utilizador = Utilizador::getUtilizador($idUtilizador);

        if ($this->utilizador == null) {
            return msgReturn("Erro! Utilizador não encontrado", 0);
        }

        $this->utilizador->setNome($utilizador['nome']);
        $this->utilizador->setNr_bi($utilizador['nr_bi']);
        $this->utilizador->setEmail($utilizador['email']);
        $this->utilizador->setTelefone($utilizador['telefone']);
        $this->utilizador->setEstado($utilizador['estado']);
        $this->utilizador->setPerfil($utilizador['perfil']);

        if (isset($utilizador['senha']) && $utilizador['senha'] != "") {
            $this->utilizador->setSenha(
                password_hash($utilizador['senha'], PASSWORD_DEFAULT)
            );
        }

        if ($this->utilizador->update()) {
            return msgReturn("Sucesso! Utilizador Actualizado", 1);
        } else {
            return msgReturn("Erro! Não consegui actualizar utilizador", 0);
        }
    }

    public function remocaoUtilizador($idUtilizador)
    {
        $this->utilizador = Utilizador::getUtilizador($idUtilizador);

        if ($this->utilizador == null) {
            return msgReturn("Erro! Utilizador não encontrado", 0);
        }

        if ($this->utilizador->delete()) {
            return msgReturn("Sucesso! Utilizador removido", 1);
        } else {
            return msgReturn("Erro! Não consegui remover utilizador", 0);
        }
    }

    public function criacaoContaResidente($utilizador)
    {
        if (Utilizador::getByEmail(trim($utilizador['email'])) !== null) {
            return msgReturn("O utilizador já existe", 0);
        }

        $this->utilizador = new Utilizador(
            null,
            trim($utilizador['nome']),
            password_hash($utilizador['senha'], PASSWORD_DEFAULT),
            "",
            trim($utilizador['email']),
            trim($utilizador['telefone']),
            "Ativo",
            "Residente"
        );

        if ($this->utilizador->save()) {
            return msgReturn("Conta criada com sucesso", 1);
        } else {
            return msgReturn("Ocorreu um erro ao gravar os dados", 0);
        }
    }

    public function login($email, $senha)
    {
        global $sessao;

        $this->utilizador = Utilizador::getByEmail(trim($email));

        if ($this->utilizador == null) {
            return "E-mail não encontrado";
        }

        if (!password_verify($senha, $this->utilizador->getSenha())) {
            return "Palavra-passe incorreta";
        }

        $sessao->login(array(
            'idUtilizador' => $this->utilizador->getIdUtilizador(),
            'email' => $this->utilizador->getEmail(),
            'nome' => $this->utilizador->getNome(),
            'perfil' => $this->utilizador->getPerfil()
        ));

        $this->registarAccao("Log in");

        if (
            $this->utilizador->getPerfil() === "Residente" &&
            isset($_SESSION['idResidenciaSelecionada']) &&
            $_SESSION['idResidenciaSelecionada'] > 0
        ) {
            header("Location: pagamentoRenda.php");
            exit();
        }

        $destinos = array(
            "Administrador" => "admin-inicio.php",
            "Tecnico" => "tecnico-inicio.php"
        );

        $destino = "residente-inicio.php";

        if (isset($destinos[$this->utilizador->getPerfil()])) {
            $destino = $destinos[$this->utilizador->getPerfil()];
        }

        header("Location: " . $destino);
        exit();
    }

    public function registarAccao($acao)
    {
        error_log("Kaya Hina: " . $acao);
    }
}
