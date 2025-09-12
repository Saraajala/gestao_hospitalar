<?php
require_once '../../config.php';

// Verificar se está logado e é médico
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'medico') {
    header('Location: ../login.php');
    exit();
}

require_once '../../model/ConsultaModel.php';
require_once '../../model/NotificacaoModel.php';

$consultaModel = new ConsultaModel($pdo);
$notificacaoModel = new NotificacaoModel($pdo);

// Buscar consultas
$consultas_agendadas = $consultaModel->listarConsultasMedico($_SESSION['usuario_id'], 'agendada');
$consultas_realizadas = $consultaModel->listarConsultasMedico($_SESSION['usuario_id'], 'realizada');

// Buscar notificações de consultas
$notificacoes = $notificacaoModel->buscarNotificacoesMedico($_SESSION['usuario_id'], 'consulta');

$mensagem = '';
if (isset($_SESSION['mensagem_sucesso'])) {
    $mensagem = '<div class="alert success">' . $_SESSION['mensagem_sucesso'] . '</div>';
    unset($_SESSION['mensagem_sucesso']);
}

if (isset($_SESSION['mensagem_erro'])) {
    $mensagem = '<div class="alert error">' . $_SESSION['mensagem_erro'] . '</div>';
    unset($_SESSION['mensagem_erro']);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Consultas - Gestão Hospitalar</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f5f5f5; color: #333; line-height: 1.6; }
        .container { max-width: 1400px; margin: 0 auto; padding: 20px; }
        header { background: #2c3e50; color: white; padding: 1rem; border-radius: 5px; margin-bottom: 20px; }
        .user-info { display: flex; justify-content: space-between; align-items: center; }
        .nav-menu { background: #34495e; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        .nav-menu a { color: white; text-decoration: none; margin-right: 15px; padding: 5px 10px; border-radius: 3px; }
        .nav-menu a:hover { background: #1abc9c; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .section { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f9fa; font-weight: bold; color: #2c3e50; }
        .btn { padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 14px; }
        .btn-primary { background: #3498db; color: white; }
        .btn-primary:hover { background: #2980b9; }
        .btn-success { background: #27ae60; color: white; }
        .btn-success:hover { background: #219653; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-warning:hover { background: #e67e22; }
        .notification-badge { background: #e74c3c; color: white; border-radius: 50%; padding: 3px 8px; font-size: 12px; margin-left: 5px; }
        .notifications-panel { background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 5px; padding: 15px; margin-bottom: 20px; }
        .notification-item { padding: 10px; border-bottom: 1px solid #ffeaa7; }
        .notification-item:last-child { border-bottom: none; }
        .urgent { color: #e74c3c; font-weight: bold; }
        h2, h3 { color: #2c3e50; margin-bottom: 20px; }
        .empty-state { text-align: center; padding: 40px; color: #7f8c8d; }
        .empty-state i { font-size: 50px; margin-bottom: 15px; display: block; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="user-info">
                <h1>Gestão Hospitalar</h1>
                <div>
                    <span>Olá, Dr. <?php echo $_SESSION['usuario_nome']; ?></span> | 
                    <a href="home.php" style="color: white;">Início</a> | 
                    <a href="../../logout.php" style="color: white;">Sair</a>
                </div>
            </div>
        </header>
        
        <div class="nav-menu">
            <a href="home.php">Início</a>
            <a href="exames.php">Exames</a>
            <a href="consultas.php">Minhas Consultas</a>
            <a href="agendar_consulta.php">Agendar Consulta</a>
            <a href="internacoes.php">Internações</a>
            <a href="notificacoes.php">Notificações 
                <?php if (count($notificacoes) > 0): ?>
                    <span class="notification-badge"><?php echo count($notificacoes); ?></span>
                <?php endif; ?>
            </a>
        </div>

        <h2>Minhas Consultas</h2>
        
        <?php echo $mensagem; ?>
        
        <!-- Notificações -->
        <?php if (count($notificacoes) > 0): ?>
        <div class="notifications-panel">
            <h3>🔔 Notificações de Consultas</h3>
            <?php foreach ($notificacoes as $notificacao): ?>
                <div class="notification-item <?php echo $notificacao['urgente'] ? 'urgent' : ''; ?>">
                    <?php echo htmlspecialchars($notificacao['mensagem']); ?>
                    <small><?php echo date('d/m/Y H:i', strtotime($notificacao['created_at'])); ?></small>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Consultas Agendadas -->
        <div class="section">
            <h3>📅 Consultas Agendadas 
                <span class="notification-badge"><?php echo count($consultas_agendadas); ?></span>
            </h3>
            
            <?php if (empty($consultas_agendadas)): ?>
                <div class="empty-state">
                    <i>📋</i>
                    <p>Nenhuma consulta agendada.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>Data Agendada</th>
                            <th>Motivo</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($consultas_agendadas as $consulta): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($consulta['paciente_nome']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($consulta['data_agendamento'])); ?></td>
                                <td><?php echo htmlspecialchars($consulta['motivo'] ?: 'Não informado'); ?></td>
                                <td>
                                    <a href="realizar_consulta.php?id=<?php echo $consulta['id']; ?>" class="btn btn-primary">
                                        Realizar Consulta
                                    </a>
                                    <a href="cancelar_consulta.php?id=<?php echo $consulta['id']; ?>" class="btn btn-warning" 
                                       onclick="return confirm('Tem certeza que deseja cancelar esta consulta?')">
                                        Cancelar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- Consultas Realizadas -->
        <div class="section">
            <h3>✅ Consultas Realizadas</h3>
            
            <?php if (empty($consultas_realizadas)): ?>
                <div class="empty-state">
                    <i>🏥</i>
                    <p>Nenhuma consulta realizada.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>Data da Consulta</th>
                            <th>Motivo</th>
                            <th>Laudo</th>
                            <th>Diagnóstico</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($consultas_realizadas as $consulta): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($consulta['paciente_nome']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($consulta['data_agendamento'])); ?></td>
                                <td><?php echo htmlspecialchars($consulta['motivo'] ?: 'Não informado'); ?></td>
                                <td><?php echo !empty($consulta['laudo']) ? '✅' : '❌'; ?></td>
                                <td>
                                    <?php if (!empty($consulta['diagnostico'])): ?>
                                        <?php echo htmlspecialchars($consulta['diagnostico']); ?>
                                    <?php else: ?>
                                        <a href="adicionar_diagnostico.php?id=<?php echo $consulta['id']; ?>" class="btn btn-success">
                                            Adicionar Diagnóstico
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>