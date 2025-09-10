<?php
require_once '../../config.php';

// Verificar se está logado e é paciente
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'paciente') {
    header('Location: ../login.php');
    exit();
}

require_once '../../controller/PacienteController.php';
$controller = new PacienteController($pdo);

// Marcar notificação como lida se solicitado
if (isset($_GET['marcar_lida'])) {
    $controller->marcarNotificacaoLida($_GET['marcar_lida']);
    header('Location: notificacoes.php');
    exit();
}

$notificacoes = $controller->getNotificacoes();
$nao_lidas = $controller->getNotificacoesNaoLidas();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notificações - Gestão Hospitalar</title>
</head>
<body>
    <h1>Gestão Hospitalar</h1>
    
    <div>
        <span>Olá, <?php echo $_SESSION['usuario_nome']; ?></span> | 
        <a href="home.php">Início</a> | 
        <a href="../../logout.php">Sair</a>
    </div>
    
    <div>
        <a href="home.php">Início</a> |
        <a href="consultas.php">Consultas</a> |
        <a href="historico.php">Histórico</a> |
        <a href="notificacoes.php">Notificações <?php echo $nao_lidas > 0 ? "($nao_lidas)" : ''; ?></a>
    </div>
    
    <h2>Minhas Notificações</h2>
    
    <?php if (count($notificacoes) > 0): ?>
        <ul>
            <?php foreach ($notificacoes as $notificacao): ?>
            <li>
                <strong><?php echo date('d/m/Y H:i', strtotime($notificacao['data_notificacao'])); ?></strong>
                <?php if ($notificacao['lida'] == 'nao'): ?>
                    <a href="notificacoes.php?marcar_lida=<?php echo $notificacao['id']; ?>">Marcar como lida</a>
                    <span style="color: red; font-weight: bold;">NOVA</span>
                <?php endif; ?>
                <br>
                <?php echo $notificacao['mensagem']; ?>
                <br>
                <small>Tipo: <?php echo $notificacao['tipo']; ?></small>
            </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Nenhuma notificação.</p>
    <?php endif; ?>
</body>
</html>