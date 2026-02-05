<?php
session_start();
ob_start();

include_once 'conexao/conexao.php';
include_once 'config/seguranca.php';
//Inclui o head
include_once './include/head.php';

// Data atual
$dataHoje = date('Y-m-d');

// Buscar consultas do dia
$sql = "
SELECT 
    c.id,
    c.horario,
    c.status,
    p.nome AS paciente,
    m.nome AS medico
FROM consultas c
INNER JOIN pacientes p ON p.id = c.paciente_id
INNER JOIN medicos m ON m.id = c.medico_id
WHERE c.data = :data
AND c.status IN ('Agendada','Confirmada')
ORDER BY c.horario
";

$stmt = $conn->prepare($sql);
$stmt->bindParam(':data', $dataHoje);
$stmt->execute();
$consultas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<title>Recepção - Check-in</title>
</head>
<?php include_once './include/menu.php'; ?>

<div class="container mt-4">

    <h4>Recepção — Consultas de Hoje</h4>
    <p class="text-muted"><?= date('d/m/Y') ?></p>

    <?php if (empty($consultas)): ?>
        <div class="alert alert-info">
            Nenhuma consulta para hoje.
        </div>
    <?php else: ?>

    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Horário</th>
                <th>Paciente</th>
                <th>Médico</th>
                <th>Status</th>
                <th class="text-end">Ação</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($consultas as $c): ?>
            <tr>
                <td><?= substr($c['horario'],0,5) ?></td>
                <td><?= $c['paciente'] ?></td>
                <td><?= $c['medico'] ?></td>
                <td>
                    <span class="badge bg-secondary">
                        <?= $c['status'] ?>
                    </span>
                </td>
                <td class="text-end">

                    <a href="<?= URL ?>recepcao_checkin?id=<?= $c['id'] ?>" 
                       class="btn btn-success btn-sm"
                       onclick="return confirm('Confirmar chegada do paciente?')">
                        Check-in
                    </a>

                    <a href="<?= URL ?>consulta-cancelar?id=<?= $c['id'] ?>" 
                       class="btn btn-danger btn-sm">
                        Cancelar
                    </a>

                </td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>

    <?php endif; ?>

</div>

<?php include_once 'include/footer.php'; ?>
