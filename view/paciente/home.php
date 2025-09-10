<?php
require_once '../../config.php';

// Verificar se está logado e é paciente
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'paciente') {
    header('Location: ../login.php');
    exit();
}

require_once '../../controller/PacienteController.php';
$controller = new PacienteController($pdo);

// VERIFICAR LEMBRETES SEMPRE QUE O PACIENTE ACESSAR A PÁGINA
$controller->verificarLembretes();

$consultas = $controller->getConsultas();
$exames = $controller->getExames();
$internacoes = $controller->getInternacoes();
$notificacoes = $controller->getNotificacoes();
$nao_lidas = $controller->getNotificacoesNaoLidas();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Paciente - Gestão Hospitalar</title>
</head>
<body>
    <h1>Gestão Hospitalar</h1>
    
    <div>
        <span>Olá, <?php echo $_SESSION['usuario_nome']; ?></span> | 
        <a href="perfil.php">Perfil</a> | 
        <a href="../../logout.php">Sair</a>
    </div>
    
    <div>
        <a href="home.php">Início</a> |
        <a href="consultas.php">Consultas</a> |
        <a href="historico.php">Histórico</a> |
        <a href="notificacoes.php">Notificações <?php echo $nao_lidas > 0 ? "($nao_lidas)" : ''; ?></a>
    </div>
    
    <h2>Bem-vindo, <?php echo $_SESSION['usuario_nome']; ?></h2>
    
    <h3>Próximas Consultas</h3>
    <?php if (count($consultas) > 0): ?>
        <ul>
            <?php foreach ($consultas as $consulta): ?>
                <li><?php echo date('d/m/Y H:i', strtotime($consulta['data_agendamento'])); ?> - Dr. <?php echo $consulta['medico_nome']; ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Nenhuma consulta agendada.</p>
    <?php endif; ?>
    
    <h3>Próximos Exames</h3>
    <?php if (count($exames) > 0): ?>
        <ul>
            <?php foreach ($exames as $exame): ?>
                <li><?php echo date('d/m/Y H:i', strtotime($exame['data_agendamento'])); ?> - <?php echo $exame['tipo_exame']; ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Nenhum exame agendado.</p>
    <?php endif; ?>
    
    <h3>Notificações Recentes</h3>
    <?php if (count($notificacoes) > 0): ?>
        <ul>
            <?php foreach (array_slice($notificacoes, 0, 3) as $notificacao): ?>
                <li>
                    <strong><?php echo date('d/m/Y H:i', strtotime($notificacao['data_notificacao'])); ?></strong><br>
                    <?php echo $notificacao['mensagem']; ?>
                    <?php if ($notificacao['lida'] == 'nao'): ?>
                        <span style="color: red; font-weight: bold;">NOVA</span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <p><a href="notificacoes.php">Ver todas as notificações</a></p>
    <?php else: ?>
        <p>Nenhuma notificação.</p>
    <?php endif; ?>
</body>
</html>