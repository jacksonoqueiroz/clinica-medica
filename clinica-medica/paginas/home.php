<?php

session_start();

include_once ('conexao/conexao.php');

//ABRIR ESSA PÁGINA QUANDO LOGADO
if ((!isset($_SESSION['id'])) AND (!isset($_SESSION['nome']))) {
	$_SESSION['msg'] = '<div class="alert alert-danger" role="alert">É necessário realizar o Login, para acessar o sistema!</div>';	
	header("Location: login.php");
}

//Inclui o head
include_once './include/head.php';
?>
<title>Home</title>
</head>
<?php



//Inclui o menu
include_once './include/menu.php';
 //echo "Página cadastro.";


// CONSULTAS HOJE
$hoje = date('Y-m-d');

$qtdHoje = $conn->query("
    SELECT COUNT(*) FROM consultas 
    WHERE data = '$hoje' AND status = 'Agendada'
")->fetchColumn();

// CONSULTAS DO MÊS
$mes = date('m');
$ano = date('Y');

$qtdMes = $conn->query("
    SELECT COUNT(*) FROM consultas 
    WHERE MONTH(data) = $mes AND YEAR(data) = $ano
")->fetchColumn();

// CANCELADAS
$canceladas = $conn->query("
    SELECT COUNT(*) FROM consultas 
    WHERE status = 'Cancelada'
")->fetchColumn();

// MÉDICOS
$medicos = $conn->query("SELECT COUNT(*) FROM medicos WHERE ativo = 1")->fetchColumn();

// PACIENTES
$pacientes = $conn->query("SELECT COUNT(*) FROM pacientes WHERE status = 'Ativo'")->fetchColumn();

// PRÓXIMAS CONSULTAS
$lista = $conn->query("
    SELECT c.horario, p.nome AS paciente, m.nome AS medico
    FROM consultas c
    INNER JOIN pacientes p ON p.id = c.paciente_id
    INNER JOIN medicos m ON m.id = c.medico_id
    WHERE c.data = '$hoje' AND c.status = 'Agendada'
    ORDER BY c.horario
")->fetchAll(PDO::FETCH_ASSOC);

?>
<div class="container mt-4">

<h4 class="mb-4">Dashboard</h4>

<div class="row">

    <div class="col-md-3">
        <div class="card text-bg-success mb-3">
            <div class="card-body">
                <h5><?= $qtdHoje ?></h5>
                <p>Consultas Hoje</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-primary mb-3">
            <div class="card-body">
                <h5><?= $qtdMes ?></h5>
                <p>Consultas no Mês</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-danger mb-3">
            <div class="card-body">
                <h5><?= $canceladas ?></h5>
                <p>Canceladas</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-dark mb-3">
            <div class="card-body">
                <h5><?= $medicos ?></h5>
                <p>Médicos Ativos</p>
            </div>
        </div>
    </div>

</div>

<div class="row">

    <div class="col-md-6">
        <div class="card recepcao">
            <a href="<?= URL ?>recepcao">
            <div class="card-header fw-bold">
               <i class="bi bi-calendar-check"></i> Próximas Consultas Hoje
            </div>
            </a>
            <ul class="list-group list-group-flush">
                <?php if (count($lista)): ?>
                    <?php foreach ($lista as $l): ?>
                        <li class="list-group-item">
                            <?= substr($l['horario'],0,5) ?> —
                            <?= $l['paciente'] ?> (<?= $l['medico'] ?>)
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li class="list-group-item text-muted">
                        Nenhuma consulta hoje
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

</div>

</div>
<?php

//Inclui o footer
include_once './include/footer.php';
?>