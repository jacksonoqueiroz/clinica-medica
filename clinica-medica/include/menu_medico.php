<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">

    <a class="navbar-brand" href="<?= URL ?>medico_home">
        👨‍⚕️ Painel Médico
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuMedico">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menuMedico">

      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <!-- HOME -->
        <li class="nav-item">
          <a class="nav-link" href="<?= URL ?>medico_home">
            Home
          </a>
        </li>

        <!-- ATENDIMENTOS -->
        <li class="nav-item">
          <a class="nav-link" href="<?= URL ?>medico_atendimento">
            Atendimentos
          </a>
        </li>

      </ul>

      <!-- USUÁRIO / SAIR -->
      <ul class="navbar-nav ms-auto">

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            <?= $_SESSION['medico_nome'] ?? 'Médico' ?>
          </a>

          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item text-danger" href="<?= URL ?>logout_medico">
                Sair
              </a>
            </li>
          </ul>
        </li>

      </ul>

    </div>
  </div>
</nav>
