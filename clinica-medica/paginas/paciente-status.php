<?php

session_start();
ob_start();

include_once ('conexao/conexao.php');
include_once ('config/seguranca.php');


//Inclui o menu
include_once './include/menu.php';
 //echo "Página cadastro.";
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$status = filter_input(INPUT_GET, 'status', FILTER_SANITIZE_SPECIAL_CHARS);

if ($id && in_array($status, ['Ativo','Inativo'])) {

    $sql = "UPDATE pacientes SET status = :status WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    $_SESSION['msg'] = [
        'tipo' => 'success',
        'titulo' => 'Status atualizado',
        'texto' => "Paciente marcado como $status."
    ];
}

header("Location: " . URL . "pacientes");
exit;
?>