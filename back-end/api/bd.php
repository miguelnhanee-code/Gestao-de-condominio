<?php

class MySQL {

    private $conecta;
    function __construct($banco) {
        $this->conectar($banco);
    }

    public function consulta($sql) {
        $resultado = mysqli_query($this->conecta, $sql);
        $this->confirmaConsulta($resultado);
        return $resultado;

    }

    private function confirmaConsulta($resultado) {
        if (!$resultado) {
            echo mysqli_error($this->conecta);
        }
    }

    public function limparValor($sql) {
        $limpaString = mysqli_real_escape_string($this->conecta, $sql);
        return $limpaString;

    }

    public function conectar($banco) {
        $this->conecta = mysqli_connect("localhost", "root", "", $banco);
        if (mysqli_connect_errno()) {
            die("Erro de Conexao com Banco de dados " . mysqli_connect_error() .
            "(" . mysqli_connect_errno() . ")");
        }
    }

    public function desconectar() {

        if (isset($this->conecta)) {
            mysqli_close($this->conecta);
            unset($this->conecta);
        }
    }

    public function fetch_array($resultado) {
        return mysqli_fetch_array($resultado);
    }

    public function fetch_assoc($resultado) {
        return mysqli_fetch_assoc($resultado);

    }

    public function nrLinhas($resultado) {
        return mysqli_num_rows($resultado);
    }

    public function idInserido() {
        return mysqli_insert_id($this->conecta);
    }

    public function linhasAfectadas() {
        return mysqli_affected_rows($this->conecta);
    }

}
