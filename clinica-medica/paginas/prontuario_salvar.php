<?php
include_once 'conexao/conexao.php';

$consulta_id = $_POST['consulta_id'];

$sql = "SELECT id FROM prontuarios WHERE consulta_id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $consulta_id);
$stmt->execute();

if ($stmt->rowCount()) {

    $sql = "
    UPDATE prontuarios SET
        queixa = :queixa,
        diagnostico = :diagnostico,
        exame = :exame,
        conduta = :conduta
    WHERE consulta_id = :consulta_id
    ";

} else {

    $sql = "
    INSERT INTO prontuarios
    (consulta_id, queixa, diagnostico, exame, conduta)
    VALUES
    (:consulta_id, :queixa, :diagnostico, :exame, :conduta)
    ";
}

$stmt = $conn->prepare($sql);
$stmt->execute($_POST);

header("Location: " . URL . "medico_atendimento");
exit;
