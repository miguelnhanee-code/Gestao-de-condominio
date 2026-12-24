
<?php

class Mensagem
{
    private $idMensagem;
    private $idUtilizador;
    private $tipo;
    private $conteudo;
    private $data_envio;

    private MySQL $banco;

    public function __construct($idMensagem, $idUtilizador, $tipo, $conteudo, $data_envio)
    {
        $this->idMensagem = $idMensagem;
        $this->idUtilizador = $idUtilizador;
        $this->tipo = $tipo;
        $this->conteudo = $conteudo;
        $this->data_envio = $data_envio;
    }

    public function getIdMensagem()
    {
        return $this->idMensagem;
    }

    public function setIdMensagem($idMensagem)
    {
        $this->idMensagem = $idMensagem;
    }

    public function getIdUtilizador()
    {
        return $this->idUtilizador;
    }

    public function setIdUtilizador($idUtilizador)
    {
        $this->idUtilizador = $idUtilizador;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
    }

    public function getConteudo()
    {
        return $this->conteudo;
    }

    public function setConteudo($conteudo)
    {
        $this->conteudo = $conteudo;
    }

    public function getData_envio()
    {
        return $this->data_envio;
    }

    public function setData_envio($data_envio)
    {
        $this->data_envio = $data_envio;
    }

    public static function getMensagem($id)
    {
        $banco = new MySQL("gestaocondominio");

        $resultado = $banco->consulta("SELECT * FROM mensagem WHERE idMensagem={$id}");

        if ($banco->nrLinhas($resultado) == 1) {
            $dados = $banco->fetch_assoc($resultado);

            return new Mensagem(
                $dados['idMensagem'],
                $dados['idUtilizador'],
                $dados['tipo'],
                $dados['conteudo'],
                $dados['data_envio']
            );
        }
    }

    public static function getMensagemById($id)
    {
        $mensagem = self::getMensagem($id);

        if ($mensagem != null) {
            return get_object_vars($mensagem);
        }
    }

    public function save()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            INSERT INTO mensagem (idUtilizador, tipo, conteudo, data_envio)
            VALUES (
                '{$this->getIdUtilizador()}',
                '{$this->getTipo()}',
                '{$this->getConteudo()}',
                '{$this->getData_envio()}'
            )
        ");

        return $resultado;
    }

    public function update()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            UPDATE mensagem SET
                idUtilizador='{$this->getIdUtilizador()}',
                tipo='{$this->getTipo()}',
                conteudo='{$this->getConteudo()}',
                data_envio='{$this->getData_envio()}'
            WHERE idMensagem={$this->getIdMensagem()}
        ");

        return $resultado;
    }

    public function deleta()
    {
        $this->banco = new MySQL("gestaocondominio");

        $resultado = $this->banco->consulta("
            DELETE FROM mensagem
            WHERE idMensagem={$this->getIdMensagem()}
        ");

        return $resultado;
    }

    public static function getAll()
    {
        $banco = new MySQL("gestaocondominio");

        $mensagens = array();

        $resultado = $banco->consulta("SELECT * FROM mensagem");

        if ($banco->nrLinhas($resultado) > 0) {
            while ($dados = $banco->fetch_assoc($resultado)) {
                $mensagem = new Mensagem(
                    $dados['idMensagem'],
                    $dados['idUtilizador'],
                    $dados['tipo'],
                    $dados['conteudo'],
                    $dados['data_envio']
                );

                array_push($mensagens, get_object_vars($mensagem));
            }
        }

        return $mensagens;
    }
}
