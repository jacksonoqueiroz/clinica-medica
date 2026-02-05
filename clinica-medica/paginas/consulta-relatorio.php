<?php
session_start();
ob_start();

include_once('conexao/conexao.php');
include_once('config/seguranca.php');

// ========================
// RECEBER ID DA CONSULTA
// ========================
$consulta_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$consulta_id) {
    header("Location: " . URL . "agenda");
    exit;
}

// ========================
// BUSCAR DADOS DA CONSULTA
// ========================
$sql = "
SELECT 
    c.id,
    c.data,
    c.horario,
    c.status,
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

if (!$consulta) {
    header("Location: " . URL . "agenda");
    exit;
}

// ========================
// HEAD + MENU
// ========================
include_once('./include/head.php');

// Cores do status
$cores = [
    'Agendada'    => 'primary',
    'Confirmada' => 'info',
    'Atendida'   => 'success',
    'Cancelada'  => 'danger',
    'Remarcada'  => 'warning'
];

$corStatus = $cores[$consulta['status']] ?? 'secondary';
?>
<title>Consulta Agendada</title>
</head>
<?php include_once('./include/menu.php'); ?>

<?php if (!empty($_SESSION['msg'])): ?>
<script>
Swal.fire({
    icon: '<?= $_SESSION['msg']['tipo'] ?>',
    title: '<?= $_SESSION['msg']['titulo'] ?>',
    text: '<?= $_SESSION['msg']['texto'] ?>'
});
</script>
<?php unset($_SESSION['msg']); endif; ?>

<div class="container mt-4">

<h4>Consulta <?= $consulta['status'] ?></h4>

<div class="card shadow-sm">
<div class="card-body">

<p><strong>Paciente:</strong> <?= $consulta['paciente'] ?></p>
<p><strong>Médico:</strong> <?= $consulta['medico'] ?></p>
<p><strong>Data:</strong> <?= date('d/m/Y', strtotime($consulta['data'])) ?></p>
<p><strong>Horário:</strong> <?= substr($consulta['horario'],0,5) ?></p>

<p>
<strong>Status:</strong>
<span class="badge bg-<?= $corStatus ?>">
<?= $consulta['status'] ?>
</span>
</p>

<hr>

<div class="d-flex gap-2 flex-wrap">

<a href="<?= URL ?>agenda" class="btn btn-secondary">
Voltar para Agenda
</a>

<?php if (in_array($consulta['status'], ['Agendada','Confirmada'])): ?>

<a href="<?= URL ?>consulta-cancelar?id=<?= $consulta_id ?>" 
   class="btn btn-danger"
   onclick="return confirm('Deseja cancelar esta consulta?')">
Cancelar Consulta
</a>

<a href="<?= URL ?>consulta-remarcar?id=<?= $consulta_id ?>" 
   class="btn btn-warning">
Remarcar Consulta
</a>

<?php endif; ?>

</div>

</div>
</div>

</div>

<?php if (!empty($_SESSION['link_whatsapp'])): ?>
<script>
setTimeout(() => {
    window.open("<?= $_SESSION['link_whatsapp'] ?>", "_blank");
}, 500);
</script>
<?php unset($_SESSION['link_whatsapp']); endif; ?>

<?php include_once('./include/footer.php'); ?>
