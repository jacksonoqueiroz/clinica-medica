<?php

session_start();
ob_start();

include_once ('conexao/conexao.php');
include_once ('config/seguranca.php');

//Inclui o head
include_once './include/head.php';

?>
<title>Remarcar Consulta</title>
</head>
<?php

//Inclui o menu
include_once './include/menu.php';
 //echo "Página cadastro.";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// if (!$id) {
//     header("Location: " . URL . "consultas");
//     exit;
// }

// =======================
// BUSCAR CONSULTA
// =======================
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$stmt = $conn->prepare("
    SELECT c.*, p.nome AS paciente, m.nome AS medico
    FROM consultas c
    INNER JOIN pacientes p ON p.id = c.paciente_id
    INNER JOIN medicos m ON m.id = c.medico_id
    WHERE c.id = :id
");
$stmt->execute([':id' => $id]);
$consulta = $stmt->fetch();


if (!$consulta) {
    header("Location: " . URL . "consultas");
    exit;
}

// =======================
// NOVA DATA/HORA
// =======================
$data_nova = filter_input(INPUT_POST, 'data');
$hora_nova = filter_input(INPUT_POST, 'hora');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 🔒 VERIFICAR CONFLITO
    $sql = "SELECT id FROM consultas
            WHERE medico_id = :medico
            AND data = :data
            AND horario = :horario
            AND id != :id";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':medico', $consulta['medico_id']);
    $stmt->bindParam(':data', $data_nova);
    $stmt->bindParam(':horario', $hora_nova);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    if ($stmt->rowCount()) {
        $_SESSION['msg'] = [
            'tipo' => 'error',
            'titulo' => 'Horário ocupado',
            'texto' => 'Esse horário já está reservado.'
        ];
    } else {

        // UPDATE
        $sql = "UPDATE consultas 
                SET data = :data, horario = :horario
                WHERE id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':data', $data_nova);
        $stmt->bindParam(':horario', $hora_nova);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $_SESSION['msg'] = [
            'tipo' => 'success',
            'titulo' => 'Consulta remarcada!',
            'texto' => 'O horário foi alterado com sucesso.'
        ];

        header("Location: " . URL . "consultas");
        exit;
    }
}
?>
<div class="container mt-4">

<h4>Remarcar Consulta</h4>

<div class="card">
<div class="card-body">

<p><strong>Paciente:</strong> <?= $consulta['paciente'] ?></p>
<p><strong>Médico:</strong> <?= $consulta['medico'] ?></p>
<p><strong>Data Atual:</strong> 
<?= date('d/m/Y', strtotime($consulta['data'])) ?> às
<?= substr($consulta['horario'],0,5) ?>
</p>

<form method="post">

<div class="mb-3">
    <label class="form-label">Nova data</label>
    <input type="date" name="data" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Novo horário</label>
    <input type="time" name="hora" class="form-control" required>
</div>

<button type="submit" class="btn btn-warning">
    Confirmar remarcação
</button>

<!-- <a href="<?= URL ?>consultas" class="btn btn-secondary">
    Cancelar
</a> -->

<a href="<?= URL ?>agenda?medico=<?= $consulta['medico_id'] ?>&remarcar=<?= $consulta['id'] ?>"
   class="btn btn-primary">
   Escolher nova data
</a>


</form>

</div>
</div>
</div>

	

<?php
//Inclui o footer
include_once './include/footer.php';
?>