<?php
session_start();
ob_start();

include_once('conexao/conexao.php');
include_once('config/helpers.php');
include_once('config/seguranca.php');

// ========================
// RECEBER DADOS (GET)
// ========================
$medico_id = filter_input(INPUT_GET, 'medico', FILTER_VALIDATE_INT);
$data      = filter_input(INPUT_GET, 'data');
$hora      = filter_input(INPUT_GET, 'hora');

if (!$medico_id || !$data || !$hora) {
    header("Location: " . URL . "agenda");
    exit;
}

// ========================
// BUSCAR MÉDICO
// ========================
$stmt = $conn->prepare("SELECT nome FROM medicos WHERE id = :id");
$stmt->bindParam(':id', $medico_id);
$stmt->execute();
$medico = $stmt->fetch(PDO::FETCH_ASSOC);

// ========================
// SALVAR CONSULTA
// ========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST['paciente_id'])) {
        $_SESSION['msg'] = [
            'tipo' => 'error',
            'titulo' => 'Paciente não informado',
            'texto' => 'Selecione ou cadastre um paciente.'
        ];
        header("Location: " . URL . "agenda");
        exit;
    }

    $paciente_id = $_POST['paciente_id'];

    try {

        $sql = "INSERT INTO consultas 
                (medico_id, paciente_id, data, horario, status)
                VALUES 
                (:medico, :paciente, :data, :hora, 'Agendada')";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':medico', $medico_id);
        $stmt->bindParam(':paciente', $paciente_id);
        $stmt->bindParam(':data', $data);
        $stmt->bindParam(':hora', $hora);
        $stmt->execute();

        $consulta_id = $conn->lastInsertId();

        // ========================
        // DADOS PARA WHATSAPP
        // ========================
        $dados = $conn->prepare("
            SELECT 
                p.nome AS paciente,
                p.telefone,
                m.nome AS medico
            FROM pacientes p
            JOIN medicos m ON m.id = :medico
            WHERE p.id = :paciente
        ");
        $dados->execute([
            ':medico'   => $medico_id,
            ':paciente' => $paciente_id
        ]);

        $info = $dados->fetch(PDO::FETCH_ASSOC);

        $mensagem  = "Olá {$info['paciente']} 😊\n\n";
        $mensagem .= "Sua consulta foi CONFIRMADA!\n\n";
        $mensagem .= "Médico: {$info['medico']}\n";
        $mensagem .= "Data: " . date('d/m/Y', strtotime($data)) . "\n";
        $mensagem .= "Horário: " . substr($hora, 0, 5);

        $telefone = preg_replace('/\D/', '', $info['telefone']);

        $_SESSION['link_whatsapp'] = "https://wa.me/55{$telefone}?text=" . urlencode($mensagem);

        $_SESSION['msg'] = [
            'tipo' => 'success',
            'titulo' => 'Consulta agendada',
            'texto' => 'Consulta agendada com sucesso!'
        ];

        header("Location: " . URL . "consulta-relatorio?id=" . $consulta_id);
        exit;

    } catch (PDOException $e) {

        $_SESSION['msg'] = [
            'tipo' => 'error',
            'titulo' => 'Erro',
            'texto' => 'Esse horário já está ocupado.'
        ];

        header("Location: " . URL . "agenda");
        exit;
    }
}

// ========================
// HTML
// ========================
include_once('./include/head.php');
?>
<title>Confirmar Consulta</title>
</head>
<?php include_once('./include/menu.php'); ?>

<div class="container mt-4">

<h4>Confirmar Consulta</h4>

<div class="card">
<div class="card-body">

<p><strong>Médico:</strong> <?= $medico['nome'] ?></p>
<p><strong>Data:</strong> <?= date('d/m/Y', strtotime($data)) ?></p>
<p><strong>Horário:</strong> <?= substr($hora,0,5) ?></p>

<form method="post">

<div class="mb-3 position-relative">
    <label class="form-label">Paciente</label>

    <input type="text" 
           id="paciente_nome" 
           class="form-control" 
           placeholder="Digite o nome do paciente"
           autocomplete="off"
           required>

    <div id="resultadoPacientes" class="list-group position-absolute w-100" style="z-index:1000;"></div>

    <input type="hidden" name="paciente_id" id="paciente_id">

    <button type="button" 
            class="btn btn-outline-primary btn-sm mt-2"
            data-bs-toggle="modal" 
            data-bs-target="#modalPaciente">
        + Cadastrar novo paciente
    </button>
</div>

<button class="btn btn-success">Confirmar Consulta</button>
<a href="<?= URL ?>agenda" class="btn btn-secondary">Cancelar</a>

</form>

</div>
</div>
</div>

<script>
function salvarPaciente() {
    const form = document.getElementById('formPaciente');
    const dados = new FormData(form);

    fetch('<?= URL ?>ajax/salvar_paciente.php', {
        method: 'POST',
        body: dados
    })
    .then(res => res.json())
    .then(ret => {

        if (ret.erro) {
            document.getElementById('erroPaciente').innerText = ret.erro;
            return;
        }

        document.getElementById('paciente_nome').value = ret.nome;
        document.getElementById('paciente_id').value = ret.id;

        bootstrap.Modal.getInstance(document.getElementById('modalPaciente')).hide();
        form.reset();
        document.getElementById('erroPaciente').innerText = '';
    })
    .catch(() => {
        document.getElementById('erroPaciente').innerText = 'Falha na comunicação com o servidor.';
    });
}
</script>

<script>
const input = document.getElementById('paciente_nome');
const resultado = document.getElementById('resultadoPacientes');
const pacienteId = document.getElementById('paciente_id');

input.addEventListener('keyup', function () {
    if (this.value.length < 3) {
        resultado.innerHTML = '';
        return;
    }

    fetch('<?= URL ?>ajax/buscar_paciente.php?q=' + this.value)
        .then(res => res.json())
        .then(dados => {
            resultado.innerHTML = '';
            dados.forEach(p => {
                const item = document.createElement('a');
                item.href = '#';
                item.className = 'list-group-item list-group-item-action';
                item.textContent = `${p.nome} (${p.cpf})`;
                item.onclick = e => {
                    e.preventDefault();
                    input.value = p.nome;
                    pacienteId.value = p.id;
                    resultado.innerHTML = '';
                };
                resultado.appendChild(item);
            });
        });
});
</script>

<?php include_once('./include/footer.php'); ?>
