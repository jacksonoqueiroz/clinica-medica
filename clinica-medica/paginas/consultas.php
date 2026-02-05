<?php

session_start();

include_once ('conexao/conexao.php');
include_once ('config/seguranca.php');
include_once './config/helpers.php';

//Inclui o head
include_once './include/head.php';

?>
<title>Consultas</title>
</head>
<?php

//Inclui o menu
include_once './include/menu.php';
 //echo "Página cadastro.";


$sql = "
SELECT 
    c.id,
    c.data,
    c.horario,
    c.status,
    p.nome AS paciente,
    p.cpf  AS cpf_paciente,
    m.nome AS medico
FROM consultas c
INNER JOIN pacientes p ON p.id = c.paciente_id
INNER JOIN medicos m   ON m.id = c.medico_id
ORDER BY c.data DESC, c.horario
";

$consultas = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);


?>
<div class="container mt-4">

<h4>Consultas Agendadas</h4>

<div class="card">
<div class="card-body">

    <?php
    // Buscar pacientes
    $pacientes = $conn->query(
        "SELECT id, nome FROM pacientes WHERE status = 'Ativo' ORDER BY nome"
    )->fetchAll(PDO::FETCH_ASSOC);

    // Buscar médicos
    $medicos = $conn->query(
        "SELECT id, nome FROM medicos ORDER BY nome"
    )->fetchAll(PDO::FETCH_ASSOC);

    // Receber filtros
    $filtroPaciente = filter_input(INPUT_GET, 'paciente', FILTER_VALIDATE_INT);
    $filtroMedico   = filter_input(INPUT_GET, 'medico', FILTER_VALIDATE_INT);
    $filtroData     = filter_input(INPUT_GET, 'data');

    $sql = "
SELECT 
    c.id,
    c.data,
    c.horario,
    c.status,
    p.nome AS paciente,
    p.cpf  AS cpf_paciente,
    m.nome AS medico
FROM consultas c
INNER JOIN pacientes p ON p.id = c.paciente_id
INNER JOIN medicos m   ON m.id = c.medico_id
WHERE c.status = 'Agendada'
";

$params = [];

// Filtro paciente
if ($filtroPaciente) {
    $sql .= " AND c.paciente_id = :paciente";
    $params[':paciente'] = $filtroPaciente;
}

// Filtro médico
if ($filtroMedico) {
    $sql .= " AND c.medico_id = :medico";
    $params[':medico'] = $filtroMedico;
}

// Filtro data
if ($filtroData) {
    $sql .= " AND c.data = :data";
    $params[':data'] = $filtroData;
}

$sql .= " ORDER BY c.data, c.horario";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$consultas = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<form method="get" class="row g-3 mb-4">

<div class="col-md-4">
    <label>Paciente</label>
    <select name="paciente" class="form-control">
        <option value="">Todos</option>
        <?php foreach ($pacientes as $p): ?>
        <option value="<?= $p['id'] ?>" <?= $filtroPaciente==$p['id']?'selected':'' ?>>
            <?= $p['nome'] ?>
        </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="col-md-4">
    <label>Médico</label>
    <select name="medico" class="form-control">
        <option value="">Todos</option>
        <?php foreach ($medicos as $m): ?>
        <option value="<?= $filtroMedico==$m['id']?'selected':'' ?>">
            <?= $m['nome'] ?>
        </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="col-md-3">
    <label>Data</label>
    <input type="date" name="data" class="form-control" value="<?= $filtroData ?>">
</div>

<div class="col-md-1 d-flex align-items-end">
    <button class="btn btn-primary">Filtrar</button>
</div>

</form>



<table class="table table-bordered table-hover">
<thead>
<tr>
    <th>Paciente</th>
    <th>CPF</th>
    <th>Médico</th>
    <th>Data</th>
    <th>Horário</th>
    <th>Status</th>
    <th width="150">Ações</th>
</tr>
</thead>
<tbody>

<?php foreach ($consultas as $c): ?>
<tr>
    <td><?= $c['paciente'] ?></td>
    <td><?= mascaraCPF($c['cpf_paciente']) ?></td>
    <td><?= $c['medico'] ?></td>
    <td><?= date('d/m/Y', strtotime($c['data'])) ?></td>
    <td><?= substr($c['horario'],0,5) ?></td>
    <td class="status">
        <span class="badge bg-<?=
            $c['status']=='Agendada' ? 'primary' :
            ($c['status']=='Cancelada' ? 'danger' : 'success')
        ?>">
            <?= $c['status'] ?>
        </span>
    </td>
    <td class="acoes">
        <a href="<?= URL ?>consulta_cancelar?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Deseja cancelar esta consulta?')">Cancelar</a>


        <a href="<?= URL ?>consulta_remarcar?id=<?= $c['id'] ?>"
           class="btn btn-sm btn-warning">
           Remarcar
        </a>
    </td>
</tr>
<?php endforeach; ?>

</tbody>
</table>

</div>
</div>
</div>


<script>
document.querySelectorAll('.cancelar').forEach(btn => {
    btn.addEventListener('click', function(e){
        e.preventDefault();
        let url = this.href;

        Swal.fire({
            title: 'Cancelar consulta?',
            text: 'Essa ação não poderá ser desfeita.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sim, cancelar',
            cancelButtonText: 'Não'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
});
</script>

<?php
//Inclui o footer
include_once './include/footer.php';
?>