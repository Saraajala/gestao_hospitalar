<?php
require_once 'config.php';

// Verificar se está logado
if (isset($_SESSION['usuario_id'])) {
    // Redirecionar com base no tipo de usuário
    if ($_SESSION['usuario_tipo'] == 'medico') {
        header('Location: view/medico/home.php');
    } else if ($_SESSION['usuario_tipo'] == 'paciente') {
        header('Location: view/paciente/home.php');
    }
    exit();
} else {
    // Se não estiver logado, ir para login
    header('Location: view/login.php');
    exit();
}
?>