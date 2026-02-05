<?php
session_start();
ob_start();

include_once ('conexao/conexao.php');
include_once './include/head.php';
?>

<title>Agenda Horários</title>
</head>

<?php include_once './include/menu.php'; ?>

<?php
// ===============================
// RECEBER PARÂMETROS
// ===============================
$medico_id = filter_input(INPUT_GET, 'medico', FILTER_VALIDATE_INT);
$data      = filter_input(INPUT_GET, 'data', FILTER_SANITIZE_SPECIAL_CHARS);

if (!$medico_id || !$data) {
    header("Location: " . URL . "agenda");
    exit;
}

// ===============================
// DIA DA SEMANA
// ===============================
$dia_semana = date('w', strtotime($data));

// ===============================
// BUSCAR MÉDICO
// ===============================
$stmt = $conn->prepare("SELECT nome FROM medicos WHERE id = :id");
$stmt->execute([':id' => $medico_id]);
$medico = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$medico) {
    header("Location: " . URL . "agenda");
    exit;
}

// ===============================
// BUSCAR HORÁRIO DO DIA
// ===============================
$stmt = $conn->prepare("
    SELECT 
        hora_inicio, 
        hora_fim, 
        intervalo,
        hora_inicio_refeicao,
        hora_fim_refeicao
    FROM horarios_medico
    WHERE medico_id = :medico
    AND dia_semana = :dia
");
$stmt->execute([
    ':medico' => $medico_id,
    ':dia'    => $dia_semana
]);

$horario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$horario) {
    echo '<div class="container mt-4">
        <div class="alert alert-warning">
            O médico não atende neste dia.
        </div>
        <a href="'.URL.'agenda?medico='.$medico_id.'" class="btn btn-secondary">
            Voltar
        </a>
    </div>';
    exit;
}

// ===============================
// CONSULTAS AGENDADAS
// ===============================
$stmt = $conn->prepare("
    SELECT DATE_FORMAT(horario, '%H:%i')
    FROM consultas
    WHERE medico_id = :medico
    AND data = :data
    AND status = 'Agendada'
");
$stmt->execute([
    ':medico' => $medico_id,
    ':data'   => $data
]);

$ocupados = $stmt->fetchAll(PDO::FETCH_COLUMN);

// ===============================
// CONFIGURAÇÕES
// ===============================
$inicio    = strtotime($horario['hora_inicio']);
$fim       = strtotime($horario['hora_fim']);
$intervalo = $horario['intervalo'] * 60;

$refInicio = $horario['hora_inicio_refeicao']
    ? strtotime($horario['hora_inicio_refeicao'])
    : null;

$refFim = $horario['hora_fim_refeicao']
    ? strtotime($horario['hora_fim_refeicao'])
    : null;
?>

<div class="container mt-4">

<h4>Horários disponíveis</h4>

<p>
    <strong>Médico:</strong> <?= $medico['nome']; ?><br>
    <strong>Data:</strong> <?= date('d/m/Y', strtotime($data)); ?>
</p>

<div class="row">
<?php
for ($h = $inicio; $h < $fim; $h += $intervalo) {

    $hora = date('H:i', $h);

    // 🥪 HORÁRIO DE REFEIÇÃO
    if ($refInicio && $refFim && $h >= $refInicio && $h < $refFim) {

        echo '
        <div class="col-md-2 mb-2">
            <button class="btn btn-secondary w-100" disabled>
                '.$hora.' <br>
                <small>Refeição</small>
            </button>
        </div>';

        continue;
    }

    // 🔴 CONSULTA OCUPADA
    if (in_array($hora, $ocupados)) {

        echo '
        <div class="col-md-2 mb-2">
            <button class="btn btn-danger w-100" disabled>
                '.$hora.'
            </button>
        </div>';

    } else {

        // 🟢 DISPONÍVEL
        echo '
        <div class="col-md-2 mb-2">
            <a href="'.URL.'agenda_confirmar?medico='.$medico_id.'&data='.$data.'&hora='.$hora.'" 
               class="btn btn-success w-100">
               '.$hora.'
            </a>
        </div>';
    }
}
?>
</div>


<a href="<?= URL ?>agenda?medico=<?= $medico_id ?>" class="btn btn-secondary mt-3">
    Voltar ao calendário
</a>

</div>

<?php include_once './include/footer.php'; ?>
    