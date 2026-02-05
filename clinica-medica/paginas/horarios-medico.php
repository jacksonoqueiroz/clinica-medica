<?php

session_start();

include_once ('conexao/conexao.php');
include_once ('config/seguranca.php');

//Inclui o head
include_once './include/head.php';

$acao = $_GET['acao'] ?? null;
$id   = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$horario_edicao = null;

//==========================
//EDITAR HORÁRIOS
//========================

if ($acao === 'editar' && $id) {
    $stmt = $conn->prepare("
        SELECT * FROM horarios_medico WHERE id = :id
    ");
    $stmt->execute([':id' => $id]);
    $horario_edicao = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$horario_edicao) {
        header("Location: " . URL . "horarios-medico");
        exit;
    }
}


// ========================
// BUSCAR MÉDICOS
// ========================
$sql = "SELECT id, nome FROM medicos WHERE ativo = 1 ORDER BY nome";
$stmt = $conn->prepare($sql);
$stmt->execute();
$medicos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ========================
// SALVAR
// ========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id          = $_POST['id'] ?? null;
    $medico_id   = $_POST['medico_id'];
    $dia_semana  = $_POST['dia_semana'];
    $hora_inicio = $_POST['hora_inicio'];
    $hora_fim    = $_POST['hora_fim'];
    $intervalo   = $_POST['intervalo'];
    $ref_inicio  = $_POST['hora_inicio_refeicao'] ?? null;
    $ref_fim     = $_POST['hora_fim_refeicao'] ?? null;

    if ($id) {
        // ✏️ UPDATE
        $sql = "UPDATE horarios_medico SET
                    medico_id = :m,
                    dia_semana = :d,
                    hora_inicio = :i,
                    hora_fim = :f,
                    intervalo = :int,
                    hora_inicio_refeicao = :ri,
                    hora_fim_refeicao = :rf
                WHERE id = :id";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':m'  => $medico_id,
            ':d'  => $dia_semana,
            ':i'  => $hora_inicio,
            ':f'  => $hora_fim,
            ':int'=> $intervalo,
            ':ri' => $ref_inicio,
            ':rf' => $ref_fim,
            ':id' => $id
        ]);

        $_SESSION['msg'] = '<div class="alert alert-success">
            Horário atualizado com sucesso!
        </div>';

    } else {
        // ➕ INSERT
        $sql = "INSERT INTO horarios_medico
                (medico_id, dia_semana, hora_inicio, hora_fim, intervalo,
                 hora_inicio_refeicao, hora_fim_refeicao)
                VALUES (:m, :d, :i, :f, :int, :ri, :rf)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':m'  => $medico_id,
            ':d'  => $dia_semana,
            ':i'  => $hora_inicio,
            ':f'  => $hora_fim,
            ':int'=> $intervalo,
            ':ri' => $ref_inicio,
            ':rf' => $ref_fim
        ]);

        $_SESSION['msg'] = '<div class="alert alert-success">
            Horário cadastrado com sucesso!
        </div>';
    }

    header("Location: " . URL . "horarios-medico");
    exit;
}

// ========================
// EXCLUIR
// ========================
if ($acao === 'excluir' && $id) {

    $stmt = $conn->prepare("
        DELETE FROM horarios_medico 
        WHERE id = :id
    ");
    $stmt->execute([':id' => $id]);

    $_SESSION['msg'] = '
        <div class="alert alert-success">
            Horário removido com sucesso!
        </div>
    ';

    header("Location: " . URL . "horarios-medico");
    exit;
}


// ========================
// LISTAR HORÁRIOS
// ========================
$sql = "SELECT h.*, m.nome AS medico
        FROM horarios_medico h
        JOIN medicos m ON m.id = h.medico_id
        ORDER BY m.nome, h.dia_semana";
$stmt = $conn->prepare($sql);
$stmt->execute();
$horarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

$dias = [
    0 => 'Domingo',
    1 => 'Segunda',
    2 => 'Terça',
    3 => 'Quarta',
    4 => 'Quinta',
    5 => 'Sexta',
    6 => 'Sábado'
];

?>
<title>Horários Médicos</title>
</head>
<?php

//Inclui o menu
include_once './include/menu.php';
 //echo "Página cadastro.";
?>
<div class="container mt-4">

    <h4>Horários do Médico</h4>

    <?php
    if (!empty($_SESSION['msg'])) {
        echo $_SESSION['msg'];
        unset($_SESSION['msg']);
    }
    ?>

    <!-- FORMULÁRIO -->
    <div class="card mb-4">
        
        <div class="card-header">Cadastrar Horário</div>
        <div class="card-body">
            <form method="post" class="row g-3">
                
                <?php if ($horario_edicao): ?>
                    <input type="hidden" name="id" value="<?= $horario_edicao['id'] ?>">
                <?php endif; ?>

                <div class="col-md-4">
                    <label class="form-label">Médico</label>
                    <select name="medico_id" class="form-select" required>
                        <option value="">Selecione</option>
                        <?php foreach ($medicos as $m): ?>
                            <option value="<?= $m['id'] ?>"
                                <?= ($horario_edicao && $horario_edicao['medico_id'] == $m['id']) ? 'selected' : '' ?>>
                                <?= $m['nome'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                </div>

                <div class="col-md-3">
                    <label class="form-label">Dia da Semana</label>
                    <select name="dia_semana" class="form-select" required>
                        <option value="">Selecione</option>
                        <?php foreach ($dias as $k => $d): ?>
                            <option value="<?= $k ?>"
                                <?= ($horario_edicao && (int)$horario_edicao['dia_semana'] === (int)$k) ? 'selected' : '' ?>>
                                <?= $d ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>


                <div class="col-md-2">
                    <label class="form-label">Início</label>
                    <input type="time" name="hora_inicio" class="form-control"       value="<?= $horario_edicao['hora_inicio'] ?? '' ?>" required>

                </div>

                <div class="col-md-2">
                    <label class="form-label">Fim</label>
                    <input type="time" name="hora_fim" class="form-control" value="<?= $horario_edicao['hora_fim'] ?? '' ?>" required>

                </div>

                <div class="col-md-1">
                    <label class="form-label">Int.</label>
                    <input type="number" name="intervalo" class="form-control" required min="5" value="<?= $horario_edicao['intervalo'] ?? '' ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Refeição Início</label>
                    <input type="time" name="hora_inicio_refeicao" class="form-control" value="<?= $horario_edicao['hora_inicio_refeicao'] ?? '' ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Refeição Fim</label>
                    <input type="time" name="hora_fim_refeicao" class="form-control" value="<?= $horario_edicao['hora_fim_refeicao'] ?? '' ?>">
                </div>


                <div class="col-12">
                    <button class="btn btn-success">Salvar</button>
                </div>

            </form>
        </div>
    </div>

    <!-- LISTAGEM -->
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Médico</th>
                        <th>Dia</th>
                        <th>Horário</th>
                        <th>Intervalo</th>
                        <th width="100">Ação</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (count($horarios) == 0): ?>
                    <tr>
                        <td colspan="5" class="text-center">Nenhum horário cadastrado</td>
                    </tr>
                <?php else:
                    foreach ($horarios as $h): ?>
                        <tr>
                            <td><?= $h['medico'] ?></td>
                            <td><?= $dias[$h['dia_semana']] ?></td>
                            <td> <?= $h['hora_inicio'] ?> às <?= $h['hora_fim'] ?><br>
                                <?php if ($h['hora_inicio_refeicao'] && $h['hora_fim_refeicao']): ?>
                                    <small class="badge bg-secondary mt-1">
                                        🥪 Refeição: <?= $h['hora_inicio_refeicao'] ?> às <?= $h['hora_fim_refeicao'] ?>
                                    </small>
                                <?php endif; ?>
                            </td>

                            <td><?= $h['intervalo'] ?> min</td>
                            <td>
                                <a href="<?= URL ?>horarios-medico?acao=excluir&id=<?= $h['id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Remover este horário?')">
                                   <i class="bi bi-trash3"></i>
                                </a>
                                <a href="<?= URL ?>horarios-medico?acao=editar&id=<?= $h['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i></a>

                            </td>
                        </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
	

<?php
//Inclui o footer
include_once './include/footer.php';
?>