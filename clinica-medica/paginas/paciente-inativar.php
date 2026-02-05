<?php

session_start();
ob_start();

include_once ('conexao/conexao.php');
include_once ('config/seguranca.php');

//Inclui o head
include_once './include/head.php';


$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {

    $sql = "UPDATE pacientes SET status = 'Inativo' WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    $_SESSION['msg'] = [
        'tipo' => 'success',
        'titulo' => 'Paciente inativado',
        'texto' => 'O paciente foi inativado com sucesso.'
    ];
}

header("Location: " . URL . "pacientes");
exit;
?>
