<?php

session_start();
ob_start();

include_once ('conexao/conexao.php');
//Inclui o head
include_once './include/head.php';

?>
<title>Médicos</title>
</head>
<?php

//Inclui o menu
include_once './include/menu.php';
 //echo "Página cadastro.";

$acao = $url[1] ?? 'listar';
$id   = $url[2] ?? null;

// Mensagens
if (!empty($_SESSION['msg'])) {
    echo $_SESSION['msg'];
    unset($_SESSION['msg']);
}

// ========================
// SALVAR
// ========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome  = trim($_POST['nome']);
    $crm   = trim($_POST['crm']);
    $tel   = trim($_POST['telefone']);
    $esp   = $_POST['especialidade_id'];
    $ativo = $_POST['ativo'] ?? 1;

    if ($acao === 'editar' && $id) {
        $sql = "UPDATE medicos 
                SET nome = :nome, crm = :crm, telefone = :tel, especialidade_id = :esp, ativo = :ativo
                WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':nome' => $nome,
            ':crm'  => $crm,
            ':tel'  => $tel,
            ':esp'  => $esp,
            ':ativo'=> $ativo,
            ':id'   => $id
        ]);

        $_SESSION['msg'] = '<div class="alert alert-success">Médico atualizado com sucesso!</div>';
    } else {
        $sql = "INSERT INTO medicos (nome, crm, telefone, especialidade_id, ativo)
                VALUES (:nome, :crm, :tel, :esp, :ativo)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':nome' => $nome,
            ':crm'  => $crm,
            ':tel'  => $tel,
            ':esp'  => $esp,
            ':ativo'=> $ativo
        ]);

        $_SESSION['msg'] = '<div class="alert alert-success">Médico cadastrado com sucesso!</div>';
    }

    header("Location: " . URL . "medicos");
    exit;
}

// ========================
// EXCLUIR
// ========================
if ($acao === 'excluir' && $id) {
    $sql = "DELETE FROM medicos WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    $_SESSION['msg'] = '<div class="alert alert-success">Médico excluído com sucesso!</div>';
    header("Location: " . URL . "medicos");
    exit;
}

// ========================
// BUSCAR MÉDICO (EDIÇÃO)
// ========================
$medico = null;
if ($acao === 'editar' && $id) {
    $sql = "SELECT * FROM medicos WHERE id = :id LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $medico = $stmt->fetch(PDO::FETCH_ASSOC);
}

// ========================
// LISTAR ESPECIALIDADES
// ========================
$sql = "SELECT id, nome FROM especialidades ORDER BY nome";
$stmt = $conn->prepare($sql);
$stmt->execute();
$especialidades = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Médicos</h4>
        <a href="<?= URL ?>medicos/novo" class="btn btn-primary">
            + Novo Médico
        </a>
    </div>

    <!-- FORMULÁRIO -->
    <?php if ($acao === 'novo' || $acao === 'editar'): ?>
        <div class="card mb-4">
            <div class="card-header">
                <?= $acao === 'editar' ? 'Editar Médico' : 'Novo Médico' ?>
            </div>
            <div class="card-body">
                <form method="post">

                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="nome" class="form-control" required
                               value="<?= $medico['nome'] ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">CRM</label>
                        <input type="text" name="crm" class="form-control" required
                               value="<?= $medico['crm'] ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Telefone</label>
                        <input type="text" name="telefone" class="form-control"
                               value="<?= $medico['telefone'] ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Especialidade</label>
                        <select name="especialidade_id" class="form-select" required>
                            <option value="">Selecione</option>
                            <?php foreach ($especialidades as $esp): ?>
                                <option value="<?= $esp['id'] ?>"
                                    <?= isset($medico['especialidade_id']) && $medico['especialidade_id'] == $esp['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($esp['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="ativo" class="form-select">
                            <option value="1" <?= isset($medico['ativo']) && $medico['ativo'] == 1 ? 'selected' : '' ?>>Ativo</option>
                            <option value="0" <?= isset($medico['ativo']) && $medico['ativo'] == 0 ? 'selected' : '' ?>>Inativo</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="<?= URL ?>medicos" class="btn btn-secondary">Cancelar</a>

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
                            <th>Nome</th>
                            <th>CRM</th>
                            <th>Especialidade</th>
                            <th>Status</th>
                            <th width="180">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT m.*, e.nome AS especialidade
                                FROM medicos m
                                JOIN especialidades e ON e.id = m.especialidade_id
                                ORDER BY m.nome";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute();
                        $medicos = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if (count($medicos) == 0):
                        ?>
                            <tr>
                                <td colspan="6" class="text-center">Nenhum médico cadastrado</td>
                            </tr>
                        <?php else:
                            foreach ($medicos as $m): ?>
                                <tr>
                                    <td><?= $m['id'] ?></td>
                                    <td><?= htmlspecialchars($m['nome']) ?></td>
                                    <td><?= $m['crm'] ?></td>
                                    <td><?= htmlspecialchars($m['especialidade']) ?></td>
                                    <td>
                                        <?= $m['ativo'] ? '<span class="badge bg-success">Ativo</span>' : '<span class="badge bg-secondary">Inativo</span>' ?>
                                    </td>
                                    <td>
                                        <a href="<?= URL ?>medicos/editar/<?= $m['id'] ?>" class="btn btn-sm btn-warning">
                                            Editar
                                        </a>
                                        <a href="<?= URL ?>medicos/excluir/<?= $m['id'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Deseja excluir este médico?')">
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