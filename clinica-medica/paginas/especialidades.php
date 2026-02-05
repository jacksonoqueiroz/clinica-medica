<?php

session_start();

include_once ('conexao/conexao.php');

if ((!isset($_SESSION['id'])) AND (!isset($_SESSION['nome']))) {
	$_SESSION['msg'] = '<div class="alert alert-danger" role="alert">É necessário realizar o Login, para acessar o sistema!</div>';	
	header("Location: login.php");
}
//Inclui o head
include_once './include/head.php';
// Ação e ID vindos da URL amigável
$acao = $url[1] ?? 'listar';
$id   = $url[2] ?? null;



// ========================
// SALVAR (INSERT / UPDATE)
// ========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);

    if ($acao === 'editar' && $id) {
        $sql = "UPDATE especialidades SET nome = :nome WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $_SESSION['msg'] = '<div class="alert alert-success">Especialidade atualizada com sucesso!</div>';
    } else {
        $sql = "INSERT INTO especialidades (nome) VALUES (:nome)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':nome', $nome);
        $stmt->execute();

        $_SESSION['msg'] = '<div class="alert alert-success">Especialidade cadastrada com sucesso!</div>';
    }

    header("Location: " . URL . "especialidades");
    exit;
}

// ========================
// EXCLUIR
// ========================
if ($acao === 'excluir' && $id) {
    $sql = "DELETE FROM especialidades WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    $_SESSION['msg'] = '<div class="alert alert-success">Especialidade excluída com sucesso!</div>';
    header("Location: " . URL . "especialidades");
    exit;
}

// ========================
// BUSCAR PARA EDIÇÃO
// ========================
$especialidade = null;
if ($acao === 'editar' && $id) {
    $sql = "SELECT * FROM especialidades WHERE id = :id LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $especialidade = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<title>Especialidades</title>
</head>
<?php

//Inclui o menu
include_once './include/menu.php';
 //echo "Página cadastro.";



?>
<div class="container mt-4">

	<?php
		// Mensagem
		if (!empty($_SESSION['msg'])) {
    		echo $_SESSION['msg'];
    		unset($_SESSION['msg']);
		}
	?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Especialidades</h4>
        <a href="<?= URL ?>especialidades/novo" class="btn btn-primary">
            + Nova Especialidade
        </a>
    </div>

    <!-- FORMULÁRIO -->
    <?php if ($acao === 'novo' || $acao === 'editar'): ?>
        <div class="card mb-4">
            <div class="card-header">
                <?= $acao === 'editar' ? 'Editar Especialidade' : 'Nova Especialidade' ?>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Nome da Especialidade</label>
                        <input type="text" name="nome" class="form-control" required
                               value="<?= $especialidade['nome'] ?? '' ?>">
                    </div>

                    <button type="submit" class="btn btn-success">
                        Salvar
                    </button>
                    <a href="<?= URL ?>especialidades" class="btn btn-secondary">
                        Cancelar
                    </a>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <!-- LISTAGEM -->
    <?php if ($acao === 'listar'): ?>
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Especialidade</th>
                            <th width="160">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM especialidades ORDER BY nome";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute();
                        $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if (count($dados) == 0):
                        ?>
                            <tr>
                                <td colspan="3" class="text-center">Nenhuma especialidade cadastrada</td>
                            </tr>
                        <?php else:
                            foreach ($dados as $esp): ?>
                                <tr>
                                    <td><?= $esp['id'] ?></td>
                                    <td><?= htmlspecialchars($esp['nome']) ?></td>
                                    <td>
                                        <a href="<?= URL ?>especialidades/editar/<?= $esp['id'] ?>"
                                           class="btn btn-sm btn-warning">
                                            Editar
                                        </a>
                                        <a href="<?= URL ?>especialidades/excluir/<?= $esp['id'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Deseja excluir esta especialidade?')">
                                            Excluir
                                        </a>
                                    </td>
                                </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>
	

<?php
//Inclui o footer
include_once './include/footer.php';
?>