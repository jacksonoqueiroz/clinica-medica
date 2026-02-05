<?php
if ($_SESSION['perfil'] !== 'Admin') {
    $_SESSION['msg'] = [
        'tipo' => 'error',
        'titulo' => 'Acesso negado',
        'texto' => 'Você não tem permissão para acessar esta área.'
    ];
    header("Location: " . URL . "home");
    exit;
}
