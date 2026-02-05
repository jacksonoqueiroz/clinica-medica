<?php

session_start();
ob_start();

include_once ('conexao/conexao.php');
include_once ('config/seguranca.php');
include_once 'config/helpers.php';


//Inclui o head
include_once './include/head.php';

?>
<title>Cadastro de Pacientes</title>
</head>
<?php

//Inclui o menu
include_once './include/menu.php';
 //echo "Página cadastro.";
// =====================
// CADASTRO
// =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome   = trim($_POST['nome']);
    $cpf    = trim($_POST['cpf']);
    $data   = $_POST['data_nascimento'];
    $tel    = $_POST['telefone'];
    $email  = $_POST['email'];
    $obs    = $_POST['observacoes'];

    // Verificar CPF duplicado
    $sql = "SELECT id FROM pacientes WHERE cpf = :cpf";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':cpf', $cpf);
    $stmt->execute();

    if ($stmt->rowCount()) {

        $_SESSION['msg'] = [
            'tipo' => 'error',
            'titulo' => 'CPF já cadastrado',
            'texto' => 'Já existe um paciente com esse CPF.'
        ];

    } else {

        $sql = "INSERT INTO pacientes 
                (nome, cpf, data_nascimento, telefone, email, observacoes)
                VALUES (:nome, :cpf, :data, :tel, :email, :obs)";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':cpf', $cpf);
        $stmt->bindParam(':data', $data);
        $stmt->bindParam(':tel', $tel);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':obs', $obs);
        $stmt->execute();

        $_SESSION['msg'] = [
            'tipo' => 'success',
            'titulo' => 'Paciente cadastrado!',
            'texto' => 'Registro salvo com sucesso.'
        ];

        header("Location: " . URL . "pacientes");
        exit;
    }
}

// =====================
// LISTAGEM
// =====================
$sql = "SELECT * FROM pacientes ORDER BY nome";
$pacientes = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container mt-4">

<h4>Cadastro de Pacientes</h4>

<div class="card mb-4">
<div class="card-body">

<form method="post">

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control" required>
    </div>

    <div class="col-md-3 mb-3">
        <label>CPF</label>
        <input type="text" name="cpf" class="form-control" required>
    </div>

    <div class="col-md-3 mb-3">
        <label>Data Nascimento</label>
        <input type="date" name="data_nascimento" class="form-control">
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label>Telefone</label>
        <input type="text" name="telefone" class="form-control">
    </div>

    <div class="col-md-4 mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>
</div>

<div class="mb-3">
    <label>Observações</label>
    <textarea name="observacoes" class="form-control"></textarea>
</div>

<button class="btn btn-success">Salvar</button>

</form>

</div>
</div>

<!-- LISTAGEM -->
<div class="card">
<div class="card-body">

<table class="table table-bordered table-hover">
<thead>
<tr>
    <th>Nome</th>
    <th>CPF</th>
    <th>Telefone</th>
    <th>Status</th>
    <th width="120">Ações</th>
</tr>
</thead>
<tbody>

<?php foreach ($pacientes as $p): ?>
<tr>
    <td><?= $p['nome'] ?></td>
    <!-- <td><?= $p['cpf'] ?></td> -->
    <td><?= mascaraCPF($p['cpf']) ?></td>
    <td><?= $p['telefone'] ?></td>
    <td class="status">
        <span class="badge bg-<?= $p['status']=='Ativo'?'success':'secondary' ?>">
            <?= $p['status'] ?>
        </span>
    </td>
    
    <td class="acoes">
    <!-- <a href="<?= URL ?>paciente-editar?id=<?= $p['id'] ?>" 
       class="btn btn-sm btn-primary">Editar</a>

    <a href="<?= URL ?>paciente-inativar?id=<?= $p['id'] ?>" 
       class="btn btn-sm btn-danger"
       onclick="return confirm('Deseja inativar este paciente?')">
       Inativar
    </a> -->
		<a href="<?= URL ?>paciente-editar?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">
			   Editar
			</a>

			<?php if ($p['status'] == 'Ativo'): ?>

			<a href="<?= URL ?>paciente-inativar?id=<?= $p['id'] ?>&status=Inativo"
			   class="btn btn-sm btn-danger"
			   onclick="return confirm('Deseja inativar este paciente?')">
			   Inativar
			</a>

			<?php else: ?>

			<a href="<?= URL ?>paciente-status?id=<?= $p['id'] ?>&status=Ativo"
			   class="btn btn-sm btn-success"
			   onclick="return confirm('Deseja ativar este paciente?')">
			   Ativar
			</a>

			<?php endif; ?>
	</td>

</tr>
<?php endforeach; ?>

</tbody>
</table>

</div>
</div>

</div>

	

<?php
//Inclui o footer
include_once './include/footer.php';
?>