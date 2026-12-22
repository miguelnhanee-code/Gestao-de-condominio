
<?php

class Arrendamento
{
    private $idArrendamento;
    private $idUtilizador;
    private $idResidencia;
    private $data_arrendamento;
    private $estado;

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
}
