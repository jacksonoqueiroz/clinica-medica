<?php
session_start();
include_once ('conexao/conexao.php');
include_once ('config/seguranca.php');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $sql = "UPDATE consultas SET status = 'Cancelada' WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    $_SESSION['msg'] = [
        'tipo' => 'success',
        'titulo' => 'Consulta cancelada',
        'texto' => 'O horário foi liberado com sucesso.'
    ];
}

header("Location: " . URL . "agenda");
exit;
