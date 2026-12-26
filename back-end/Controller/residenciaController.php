<?php

include_once(__DIR__ . "/../api/bd.php");
include_once(__DIR__ . "/../Model/residenciaModel.php");

class ResidenciaController
{
    private Residencia $residencia;

    public function __construct() {}

    public function listarResidencia()
    {
        return encode(Residencia::getAll());
    }

    public function encontraResidencia($idResidencia)
    {
        $residencia = Residencia::getResidenciaById($idResidencia);
        if ($residencia) {
            return encode($residencia);
        }
    }

    public function criacaoResidencia($dados)
    {
        // 25.000,00 passa a 25000.00
        $valorMensal = str_replace(",", ".", str_replace(".", "", $dados['valor-mensal']));
        $this->residencia = new Residencia(
            null,
            $dados['tipologia'],
            $dados['descricao'],
            $valorMensal,
            $dados['numero-contador'],
            $this->guardarImagem("imagem-principal"),
            "Disponível"
        );
        $idResidencia = $this->residencia->save();
        if ($idResidencia) {
            for ($i = 1; $i <= 3; $i++) {
                $caminho = $this->guardarImagem("imagem-extra-$i");
                if ($caminho !== "") {
                    $this->criacaoImagemResidencia($idResidencia, $caminho, $i);
                }
            }
            return msgReturn("Sucesso! Residência adicionada", 1);
        }
        return msgReturn("Erro! Não consegui adicionar residência", 0);
    }
    
    public function edicaoResidencia($idResidencia, $residencia)
    {
        $this->residencia = Residencia::getResidencia($idResidencia);
        if ($this->residencia == null) {
            return msgReturn("Erro! Residência não encontrada", 0);
        }

        $this->residencia->setTipologia($residencia['tipologia']);
        $this->residencia->setDescricao($residencia['descricao']);
        $this->residencia->setValorMensal($residencia['valor_mensal']);
        $this->residencia->setContadorAgua($residencia['contador_agua']);
        $this->residencia->setFoto($residencia['foto']);
        $this->residencia->setEstado($residencia['estado']);

        if ($this->residencia->update()) {
            return msgReturn("Sucesso! Residência actualizada", 1);
        }

        return msgReturn("Erro! Não consegui actualizar residência", 0);
    }

    public function remocaoResidencia($idResidencia)
    {
        $this->residencia = Residencia::getResidencia($idResidencia);
        if ($this->residencia == null) {
            return msgReturn("Erro! Residência não encontrada", 0);
        }

        if ($this->residencia->delete()) {
            return msgReturn("Sucesso! Residência removida", 1);
        }

        return msgReturn("Erro! Não consegui remover residência", 0);
    }

    public function listarImagensResidencia($idResidencia)
    {
        return encode(Residencia::getImagens((int) $idResidencia));
    }

    public function guardarImagem($campo)
    {
        if (!isset($_FILES[$campo]) || $_FILES[$campo]['error'] !== UPLOAD_ERR_OK) {
            return "";
        }

        $pasta = __DIR__ . "/../../front-end/uploads/residencias/";
        if (!is_dir($pasta)) {
            mkdir($pasta, 0777, true);
        }

        $extensao = pathinfo($_FILES[$campo]['name'], PATHINFO_EXTENSION);
        $nome = uniqid() . "." . $extensao;
        move_uploaded_file($_FILES[$campo]['tmp_name'], $pasta . $nome);
        return "uploads/residencias/" . $nome;
    }

    public function ultimoIdResidencia()
    {
        if (isset($this->residencia)) {
            return $this->residencia->getIdResidencia();
        }
        return 0;
    }

    public function criacaoImagemResidencia($idResidencia, $caminho, $ordem)
    {
        if (Residencia::guardarImagemResidencia($idResidencia, $caminho, $ordem)) {
            return msgReturn("Sucesso! Imagem adicionada à residência", 1);
        }
        return msgReturn("Erro! Não consegui adicionar imagem à residência", 0);
    }
}
