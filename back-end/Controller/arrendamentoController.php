    <?php

    include_once(__DIR__ . "/../Model/arrendamentoModel.php");

    $conexao = mysqli_connect("localhost", "root", "", "gestaocondominio");


    function verificarArrendamento($idUtilizador)
    {
        global $conexao;
        $sql = "select * from arrendamento
            where idUtilizador=" . $idUtilizador . " and estado='Ativo'";
        $result = mysqli_query($conexao, $sql);

        return $result && mysqli_num_rows($result) > 0;
    }

    function listarArrendamento()
    {
        global $conexao;
        $arrendamentos = array();
        $sql = "select * from arrendamento";
        $result = mysqli_query($conexao, $sql);

        if ($result) {
            while ($rs = mysqli_fetch_assoc($result)) {
                $arrendamento = new Arrendamento(
                    $rs['idArrendamento'],
                    $rs['idUtilizador'],
                    $rs['idResidencia'],
                    $rs['data_arrendamento'],
                    $rs['estado']
                );
                array_push($arrendamentos, $arrendamento);
            }
        }

        return $arrendamentos;
    }

    function criacaoArrendamento($arrendamento)
    {
        global $conexao;
        $sql = "INSERT INTO arrendamento (idUtilizador, idResidencia, data_arrendamento, estado)
            VALUES (?, ?, ?, ?)";
        $consulta = mysqli_prepare($conexao, $sql);
        if (!$consulta) {
            error_log("Erro ao preparar o arrendamento: " . mysqli_error($conexao));
            return false;
        }

        $idUtilizador = (int) $arrendamento->getIdUtilizador();
        $idResidencia = (int) $arrendamento->getIdResidencia();
        $dataArrendamento = $arrendamento->getData_arrendamento();
        $estado = $arrendamento->getEstado();
        mysqli_stmt_bind_param(
            $consulta,
            "iiss",
            $idUtilizador,
            $idResidencia,
            $dataArrendamento,
            $estado
        );

        if (!mysqli_stmt_execute($consulta)) {
            error_log("Erro ao registar o arrendamento: " . mysqli_stmt_error($consulta));
            mysqli_stmt_close($consulta);
            return false;
        }

        mysqli_stmt_close($consulta);
        return true;
    }

    function remocaoArrendamento($idArrendamento)
    {
        global $conexao;
        $sql = "delete from arrendamento where idArrendamento=" . $idArrendamento;
        mysqli_query($conexao, $sql);
    }

    function edicaoArrendamento($arrendamento)
    {
        global $conexao;
        $sql = "update arrendamento set
        idUtilizador='{$arrendamento->getIdUtilizador()}',
        idResidencia='{$arrendamento->getIdResidencia()}',
        data_arrendamento='{$arrendamento->getData_arrendamento()}',
        estado='{$arrendamento->getEstado()}'
        where idArrendamento={$arrendamento->getIdArrendamento()}";
        $result = mysqli_query($conexao, $sql);

        if (!$result) {
            echo "Ocorreu um erro ao atualizar os dados: " . mysqli_error($conexao);
        }
    }

    function encontraArrendamento($id)
    {
        global $conexao;
        $sql = "select * from arrendamento where idArrendamento=" . $id;
        $result = mysqli_query($conexao, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $rs = mysqli_fetch_assoc($result);
            return new Arrendamento(
                $rs['idArrendamento'],
                $rs['idUtilizador'],
                $rs['idResidencia'],
                $rs['dataArrendamento'],
                $rs['estado']
            );
        }

        return null;
    }



    function encontraArrendamentoAtivo($idUtilizador)
    {
        global $conexao;
        $sql = "select * from arrendamento
            where idUtilizador=" . $idUtilizador . " and estado='Ativo'
            limit 1";
        $result = mysqli_query($conexao, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $rs = mysqli_fetch_assoc($result);
            return new Arrendamento(
                $rs['idArrendamento'],
                $rs['idUtilizador'],
                $rs['idResidencia'],
                $rs['data_arrendamento'],
                $rs['estado']
            );
        }

        return null;
    }
