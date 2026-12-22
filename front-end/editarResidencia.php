<?php

include_once(__DIR__ . "/../back-end/Controller/residenciaController.php");

function guardarImagem($campo)
{
  if (!isset($_FILES[$campo]) || $_FILES[$campo]['error'] !== UPLOAD_ERR_OK) {
    return "";
  }
  $pasta = __DIR__ . "/uploads/residencias/";
  if (!is_dir($pasta)) {
    mkdir($pasta, 0777, true);
  }
  $extensao = pathinfo($_FILES[$campo]['name'], PATHINFO_EXTENSION);
  $nome = uniqid() . "." . $extensao;
  move_uploaded_file($_FILES[$campo]['tmp_name'], $pasta . $nome);
  return "uploads/residencias/" . $nome;
}

if (isset($_POST['gravar']) && !empty($_GET['id'])) {
  $existente = encontraResidencia($_GET['id']);
  if ($existente && !empty($_POST['tipologia']) && !empty($_POST['valor-mensal']) && !empty($_POST['contador'])) {

    $foto = guardarImagem("foto");
    if ($foto === "") {
      $foto = $existente->getFoto();
    }

    $editada = new Residencia(
      $existente->getIdResidencia(),
      $_POST['tipologia'],
      $_POST['descricao'],
      $_POST['valor-mensal'],
      $_POST['contador'],
      $foto,
      $_POST['estado']
    );
    edicaoResidencia($editada);
  }
  header('Location: listarResidencias.php');
  exit;
}

$id = '';
if (isset($_GET['id'])) {
  $id = $_GET['id'];
}

$residencia = null;
if (!empty($id)) {
  $residencia = encontraResidencia($id);
}

$tipologia = '';
$estado = 'Disponível';
$descricao = '';
$valorMensal = '';
$contador = '';

if ($residencia) {
  $tipologia = $residencia->getTipologia();
  $estado = $residencia->getEstado();
  $descricao = $residencia->getDescricao();
  $valorMensal = $residencia->getValorMensal();
  $contador = $residencia->getContadorAgua();
}

$selDisponivel = '';
$selOcupada = '';
$selIndisponivel = '';
if ($estado == 'Disponível') {
  $selDisponivel = 'selected';
}
if ($estado == 'Ocupada') {
  $selOcupada = 'selected';
}
if ($estado == 'Indisponivel') {
  $selIndisponivel = 'selected';
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
  <link rel="stylesheet" href="css/editarResidencia.css" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Editar residência | Kaya Hina</title>
  
  <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body class="modal-document">
  <main class="contentor">
    <div class="sobreposicao sobreposicao--embed" id="modal-editar-residencia">
      <a class="sobreposicao__fechar" href="listarResidencias.php#fechar" target="_parent" aria-label="Fechar modal"></a>
      <form class="modal" action="editarResidencia.php?id=<?= $id ?>" method="post" enctype="multipart/form-data" target="_parent">
        <a class="modal__fechar" href="listarResidencias.php#fechar" target="_parent" aria-label="Fechar modal">&times;</a>
        <h1 class="modal__titulo">Editar residência</h1>
        <div class="modal__grade">
          <div class="modal__campo modal__campo--largo">
            <label for="foto">Foto</label>
            <input class="campo" id="foto" name="foto" type="file" accept="image/*">
          </div>
          <div class="modal__campo">
            <label for="tipologia">Tipologia</label>
            <input class="campo" id="tipologia" name="tipologia" type="text" value="<?= $tipologia ?>">
          </div>
          <div class="modal__campo">
            <label for="estado">Estado</label>
            <select class="campo" id="estado" name="estado">
              <option <?= $selDisponivel ?>>Disponível</option>
              <option <?= $selOcupada ?>>Ocupada</option>
              <option <?= $selIndisponivel ?>>Indisponivel</option>

            </select>
          </div>
          <div class="modal__campo modal__campo--largo">
            <label for="descricao">Descrição</label>
            <textarea class="campo" id="descricao" name="descricao"><?= $descricao ?></textarea>
          </div>
          <div class="modal__campo">
            <label for="valor-mensal">Valor mensal (MT)</label>
            <input class="campo" id="valor-mensal" name="valor-mensal" type="text" value="<?= $valorMensal ?>">
          </div>
          <div class="modal__campo">
            <label for="contador">Número do contador</label>
            <input class="campo" id="contador" name="contador" type="text" value="<?= $contador ?>">
          </div>
        </div>
        <div class="modal__acoes">
          <button class="botao" type="submit" name="gravar">Guardar alterações</button>
          <a class="botao botao--claro" href="listarResidencias.php#fechar" target="_parent">Cancelar</a>
        </div>
      </form>
    </div>
  </main>
</body>

</html>
