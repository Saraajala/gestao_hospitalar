<?php
require_once '../../config.php';

// Verificar se está logado e é médico
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'medico') {
    header('Location: ../login.php');
    exit();
}

require_once '../../model/MedicoModel.php';

$medicoModel = new MedicoModel($pdo);
$notificacoes = $medicoModel->listarNotificacoes($_SESSION['usuario_id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notificações - Gestão Hospitalar</title>
</head>
<body>
    <h1>Gestão Hospitalar</h1>
    
    <div>
        <span>Olá, Dr. <?php echo $_SESSION['usuario_nome']; ?></span> | 
        <a href="home.php">Início</a> | 
        <a href="../../logout.php">Sair</a>
    </div>
    
    <div>
        <a href="home.php">Início</a> |
        <a href="exames.php">Exames</a> |
        <a href="consultas.php">Consultas</a> |
        <a href="internacoes.php">Internações</a> |
        <a href="notificacoes.php">Notificações</a>
    </div>
    
    <h2>Minhas Notificações</h2>
    
    <?php if (count($notificacoes) > 0): ?>
        <ul>
            <?php foreach ($notificacoes as $notificacao): ?>
            <li>
                <strong><?php echo $notificacao['data_notificacao']; ?></strong><br>
                <?php echo $notificacao['mensagem']; ?>
            </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Nenhuma notificação.</p>
    <?php endif; ?>
</body>
</html>