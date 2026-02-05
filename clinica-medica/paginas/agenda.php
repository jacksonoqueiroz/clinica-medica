<?php

session_start();
ob_start();

include_once ('conexao/conexao.php');
include_once ('config/seguranca.php');

//Inclui o head
include_once './include/head.php';

// ========================
// BUSCAR MÉDICOS
// ========================
$sql = "SELECT id, nome FROM medicos WHERE ativo = 1 ORDER BY nome";
$stmt = $conn->prepare($sql);
$stmt->execute();
$medicos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ========================
// RECEBER MÉDICO
// ========================
$medico_id = filter_input(INPUT_GET, 'medico', FILTER_VALIDATE_INT);

// ========================
// RECEBER MÊS / ANO (NAVEGAÇÃO)
// ========================
$mes = filter_input(INPUT_GET, 'mes', FILTER_VALIDATE_INT) ?? date('m');
$ano = filter_input(INPUT_GET, 'ano', FILTER_VALIDATE_INT) ?? date('Y');

// ========================
// DATAS BASE
// ========================
$primeiroDia = strtotime("$ano-$mes-01");
$totalDias   = date('t', $primeiroDia);
$hoje        = date('Y-m-d');

// ========================
// LIMITE DE AGENDAMENTO (6 MESES)
// ========================
$dataLimite = date('Y-m-d', strtotime('+6 months'));


// ========================
// DIAS DA SEMANA DO MÉDICO
// ========================
$diasAtendimento = [];

if ($medico_id) {
    $sql = "SELECT dia_semana FROM horarios_medico WHERE medico_id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $medico_id);
    $stmt->execute();
    $diasAtendimento = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

$diasSemana = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];

// ========================
// CALCULAR MÊS ANTERIOR / PRÓXIMO
// ========================
$mesAnterior = $mes - 1;
$anoAnterior = $ano;
$mesProximo  = $mes + 1;
$anoProximo  = $ano;

if ($mesAnterior < 1) {
    $mesAnterior = 12;
    $anoAnterior--;
}

if ($mesProximo > 12) {
    $mesProximo = 1;
    $anoProximo++;
}
?>
<title>Agenda do Médico</title>
</head>

<?php include_once './include/menu.php'; ?>

<div class="container mt-4">

<?php if (!empty($_SESSION['link_whatsapp'])): ?>
<script>
    window.open("<?= $_SESSION['link_whatsapp'] ?>", "_blank");
</script>
<?php unset($_SESSION['link_whatsapp']); endif; ?>

<h4>Agenda do Médico</h4>

<!-- SELECIONAR MÉDICO -->
<form method="get" class="row mb-4">
    <div class="col-md-4">
        <label class="form-label">Selecione o médico</label>
        <select name="medico" class="form-select" onchange="this.form.submit()">
            <option value="">Selecione</option>
            <?php foreach ($medicos as $m): ?>
                <option value="<?= $m['id'] ?>" <?= ($medico_id == $m['id']) ? 'selected' : '' ?>>
                    <?= $m['nome'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <?php if ($medico_id): ?>
        <input type="hidden" name="mes" value="<?= $mes ?>">
        <input type="hidden" name="ano" value="<?= $ano ?>">
    <?php endif; ?>
</form>

<?php if ($medico_id): ?>

<!-- NAVEGAÇÃO DE MÊS -->
<div class="d-flex justify-content-between mb-2">
    <a href="<?= URL ?>agenda?medico=<?= $medico_id ?>&mes=<?= $mesAnterior ?>&ano=<?= $anoAnterior ?>"
       class="btn btn-outline-secondary btn-sm">
        ◀ Mês anterior
    </a>

    <strong><?= date('m/Y', $primeiroDia) ?></strong>

    <?php
        $dataProximoMes = date('Y-m-d', strtotime("$anoProximo-$mesProximo-01"));
        ?>

        <?php if ($dataProximoMes <= $dataLimite): ?>
            <a href="<?= URL ?>agenda?medico=<?= $medico_id ?>&mes=<?= $mesProximo ?>&ano=<?= $anoProximo ?>"
               class="btn btn-outline-secondary btn-sm">
                Próximo mês ▶
            </a>
        <?php endif; ?>
</div>

<!-- CALENDÁRIO -->
<div class="card">
    <div class="card-body">

        <div class="row text-center fw-bold">
            <?php foreach ($diasSemana as $d): ?>
                <div class="col border"><?= $d ?></div>
            <?php endforeach; ?>
        </div>

        <div class="row text-center">
        <?php
        $diaSemanaInicio = date('w', $primeiroDia);

        // Espaços vazios
        for ($i = 0; $i < $diaSemanaInicio; $i++) {
            echo '<div class="col border p-3"></div>';
        }

        for ($dia = 1; $dia <= $totalDias; $dia++) {

            $dataAtual = date('Y-m-d', strtotime("$ano-$mes-$dia"));
            $diaSemana = date('w', strtotime($dataAtual));

            $atende   = in_array($diaSemana, $diasAtendimento);
            $passado   = ($dataAtual < $hoje);
            $futuroLimite = ($dataAtual > $dataLimite);


            if ($atende && !$passado && !$futuroLimite) {
                echo '
                <div class="col border p-3">
                    <a href="' . URL . 'agenda_horarios?medico=' . $medico_id . '&data=' . $dataAtual . '" 
                       class="btn btn-outline-success btn-sm">
                       ' . $dia . '
                    </a>
                </div>';
            } else {
                echo '
                <div class="col border p-3 text-muted bg-light">
                    ' . $dia . '
                </div>';
            }

            if ($diaSemana == 6) {
                echo '</div><div class="row text-center">';
            }
        }
        ?>
        </div>

    </div>
</div>

<?php endif; ?>

</div>

	

<?php
//Inclui o footer
include_once './include/footer.php';
?>