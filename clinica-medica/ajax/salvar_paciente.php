<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);



include_once('../conexao/conexao.php');

header('Content-Type: application/json; charset=utf-8');

$nome     = trim($_POST['nome'] ?? '');
$cpf      = trim($_POST['cpf'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email    = trim($_POST['email'] ?? '');

if (!$nome || !$cpf) {
    echo json_encode(['erro' => 'Nome e CPF são obrigatórios']);
    exit;
}

// Verificar CPF duplicado
$verifica = $conn->prepare("SELECT id FROM pacientes WHERE cpf = :cpf");
$verifica->bindParam(':cpf', $cpf);
$verifica->execute();

if ($verifica->rowCount() > 0) {
    echo json_encode(['erro' => 'CPF já cadastrado']);
    exit;
}

$sql = "INSERT INTO pacientes (nome, cpf, telefone, email, status)
        VALUES (:nome, :cpf, :telefone, :email, 'Ativo')";

$stmt = $conn->prepare($sql);
$stmt->bindParam(':nome', $nome);
$stmt->bindParam(':cpf', $cpf);
$stmt->bindParam(':telefone', $telefone);
$stmt->bindParam(':email', $email);
$stmt->execute();

echo json_encode([
    'id'   => $conn->lastInsertId(),
    'nome' => $nome,
]);
