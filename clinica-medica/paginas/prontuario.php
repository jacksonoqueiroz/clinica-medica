<?php
session_start();
ob_start();

include_once 'conexao/conexao.php';
include_once 'config/seguranca.php';
include_once 'include/head.php';

$consulta_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$consulta_id) {
    header("Location: " . URL . "medico_atendimento");
    exit;
}

// Buscar dados da consulta
$sql = "
SELECT 
    c.id,
    p.nome AS paciente,
    m.nome AS medico
FROM consultas c
INNER JOIN pacientes p ON p.id = c.paciente_id
INNER JOIN medicos m ON m.id = c.medico_id
WHERE c.id = :id
";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $consulta_id);
$stmt->execute();
$consulta = $stmt->fetch(PDO::FETCH_ASSOC);

// Buscar prontuário
$sql = "SELECT * FROM prontuarios WHERE consulta_id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $consulta_id);
$stmt->execute();
$prontuario = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<title>Prontuário Médico</title>
</head>
<?php include_once 'include/menu.php'; ?>

<div class="container mt-4">

<h4>Prontuário</h4>

<div class="card shadow-sm">
<div class="card-body">

<p><strong>Paciente:</strong> <?= $consulta['paciente'] ?></p>
<p><strong>Médico:</strong> <?= $consulta['medico'] ?></p>

<form method="post" action="<?= URL ?>prontuario_salvar">

<input type="hidden" name="consulta_id" value="<?= $consulta_id ?>">

<div class="mb-3">
    <label>Queixa Principal</label>
    <textarea name="queixa" class="form-control"><?= $prontuario['queixa'] ?? '' ?></textarea>
</div>

<div class="mb-3">
    <label>Diagnóstico</label>
    <textarea name="diagnostico" class="form-control"><?= $prontuario['diagnostico'] ?? '' ?></textarea>
</div>

<div class="mb-3">
    <label>Exame</label>
    <textarea name="exame" class="form-control"><?= $prontuario['exame'] ?? '' ?></textarea>
</div>

<div class="mb-3">
    <label>Conduta</label>
    <textarea name="conduta" class="form-control"><?= $prontuario['conduta'] ?? '' ?></textarea>
</div>

<button class="btn btn-success">Salvar Prontuário</button>
<a href="<?= URL ?>medico_finalizar?id=<?= $consulta_id ?>" class="btn btn-primary">
    Finalizar Atendimento
</a>

</form>

</div>
</div>

</div>

<?php include_once 'include/footer.php'; ?>
