
<?php

session_start();

include_once ('conexao/conexao.php');
include_once ('config/seguranca.php');

//Inclui o head
include_once './include/head.php';

?>
<title>Horários</title>
</head>
<?php

//Inclui o menu
include_once './include/menu.php';
 //echo "Página cadastro.";

//$medico_id = $url[2];
//$data = $url[3];

$diaSemana = date('w', strtotime($data));

// Buscar horário do médico
$sql = "SELECT * FROM horarios_medico 
        WHERE medico_id = :m AND dia_semana = :d";
$stmt = $conn->prepare($sql);
$stmt->execute([
    ':m' => $medico_id,
    ':d' => $diaSemana
]);
$horario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$horario) {
    echo "<div class='alert alert-warning'>Médico não atende nesse dia.</div>";
    exit;
}

// Buscar horários ocupados
$sql = "SELECT hora FROM consultas 
        WHERE medico_id = :m AND data = :d";
$stmt = $conn->prepare($sql);
$stmt->execute([
    ':m' => $medico_id,
    ':d' => $data
]);
$ocupados = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Gerar horários
$inicio = strtotime($horario['hora_inicio']);
$fim = strtotime($horario['hora_fim']);
$intervalo = $horario['intervalo'] * 60;

?>

<div class="container mt-4">
    <h4>Horários - <?= date('d/m/Y', strtotime($data)) ?></h4>

    <div class="row">
    <?php
    for ($h = $inicio; $h < $fim; $h += $intervalo) {
        $hora = date('H:i', $h);
        $ocupado = in_array($hora, $ocupados);

        $classe = $ocupado ? 'btn-danger disabled' : 'btn-success';

        echo "<div class='col-md-2 mb-2'>";
        echo "<button class='btn $classe w-100'>$hora</button>";
        echo "</div>";
    }
    ?>
    </div>
</div>

<?php
//Inclui o footer
include_once './include/footer.php';
?>