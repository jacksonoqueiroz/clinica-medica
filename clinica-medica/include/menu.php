<?php
include_once ('conexao/conexao.php');
include_once ('config/config.php');

// SEGURANÇA
if ((!isset($_SESSION['id'])) AND (!isset($_SESSION['nome']))) {
    $_SESSION['msg'] = '<div class="alert alert-danger">É necessário realizar login.</div>';
    header("Location: login.php");
    exit;
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="<?= URL ?>home">
            Clínica Médica
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <!-- HOME -->
                <li class="nav-item">
                    <a class="nav-link" href="<?= URL ?>home">
                        <i class="bi bi-house-door"></i> Home
                    </a>
                </li>

                <!-- Agenda -->
                <li class="nav-item">
                    <a class="nav-link" href="<?= URL ?>agenda">
                        <i class="bi bi-calendar-check"></i> Agenda
                    </a>
                </li>

                <!-- Horários Médico -->
                <li class="nav-item">
                    <a class="nav-link" href="<?= URL ?>horarios-medico">
                        <i class="bi bi-clock"></i> Horarios-medico
                    </a>
                </li>

                <!-- CADASTRAR -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-plus-circle"></i> Cadastrar
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark">

                        <li>
                            <a class="dropdown-item" href="<?= URL ?>medicos">
                                <i class="bi bi-person-badge"></i> Médico
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="<?= URL ?>pacientes">
                                <i class="bi bi-people"></i> Paciente
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="<?= URL ?>especialidades">
                                <i class="bi bi-journal-medical"></i> Especialidade
                            </a>
                        </li>

                    </ul>
                </li>

                <!-- LISTAR -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-list-ul"></i> Listar
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark">

                        <li>
                            <a class="dropdown-item" href="<?= URL ?>consultas">
                                <i class="bi bi-calendar-check"></i> Consultas
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="<?= URL ?>pacientes">
                                <i class="bi bi-person"></i> Pacientes
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="<?= URL ?>medicos">
                                <i class="bi bi-person-lines-fill"></i> Médicos
                            </a>
                        </li>

                    </ul>
                </li>

                <!-- SAIR -->
                <li class="nav-item">
                    <a class="nav-link text-danger" href="<?= URL ?>sair">
                        <i class="bi bi-box-arrow-right"></i> Sair
                    </a>
                </li>

            </ul>

            <!-- PERFIL -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center" href="<?= URL ?>perfil">
                        <img src="<?= ASSETS ?>images/<?= $_SESSION['imagem'] ?>"
                             class="rounded-circle me-2"
                             width="32" height="32">
                        <?= $_SESSION['nome'] ?> - 
                        <?= $_SESSION['perfil'] ?>
                    </a>
                </li>
            </ul>

        </div>
    </div>
</nav>
