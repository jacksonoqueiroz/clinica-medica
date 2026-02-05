<?php

session_start();
ob_start();

include_once ('conexao/conexao.php');
include_once ('config/seguranca.php');

//Inclui o head
include_once './include/head.php';

?>
<title>Editar Cadastro Pacientes</title>
</head>
<?php

//Inclui o menu
include_once './include/menu.php';
 //echo "Página cadastro.";
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: " . URL . "pacientes");
    exit;
}

// Buscar paciente
$sql = "SELECT * FROM pacientes WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();

$paciente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$paciente) {
    header("Location: " . URL . "pacientes");
    exit;
}

// Atualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome   = $_POST['nome'];
    $tel    = $_POST['telefone'];
    $email  = $_POST['email'];
    $obs    = $_POST['observacoes'];
    $status = $_POST['status'];

    $sql = "UPDATE pacientes SET 
            nome = :nome,
            telefone = :tel,
            email = :email,
            observacoes = :obs,
            status = :status
            WHERE id = :id";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':tel', $tel);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':obs', $obs);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    $_SESSION['msg'] = [
        'tipo' => 'success',
        'titulo' => 'Paciente atualizado',
        'texto' => 'Dados alterados com sucesso.'
    ];

    header("Location: " . URL . "pacientes");
    exit;
}

?>
<div class="container mt-4">

<h4>Editar Paciente</h4>

<div class="card">
<div class="card-body">

<form method="post">

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control"
               value="<?= $paciente['nome'] ?>" required>
    </div>

    <div class="col-md-3 mb-3">
        <label>CPF</label>
        <input type="text" class="form-control"
               value="<?= $paciente['cpf'] ?>" disabled>
    </div>

    <div class="col-md-3 mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="Ativo" <?= $paciente['status']=='Ativo'?'selected':'' ?>>Ativo</option>
            <option value="Inativo" <?= $paciente['status']=='Inativo'?'selected':'' ?>>Inativo</option>
        </select>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label>Telefone</label>
        <input type="text" name="telefone" class="form-control"
               value="<?= $paciente['telefone'] ?>">
    </div>

    <div class="col-md-4 mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
               value="<?= $paciente['email'] ?>">
    </div>
</div>

<div class="mb-3">
    <label>Observações</label>
    <textarea name="observacoes" class="form-control"><?= $paciente['observacoes'] ?></textarea>
</div>

<button class="btn btn-success">Salvar Alterações</button>
<a href="<?= URL ?>pacientes" class="btn btn-secondary">Voltar</a>

</form>

</div>
</div>
</div>


<?php
//Inclui o footer
include_once './include/footer.php';
?>