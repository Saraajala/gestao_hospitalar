<?php
require_once '../../config.php';

// Verificar se está logado e é médico
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'medico') {
    header('Location: ../login.php');
    exit();
}

require_once '../../model/ConsultaModel.php';
require_once '../../model/UsuarioModel.php';
require_once '../../model/NotificacaoModel.php';

$consultaModel = new ConsultaModel($pdo);
$usuarioModel = new UsuarioModel($pdo);
$notificacaoModel = new NotificacaoModel($pdo);

// Buscar pacientes
$pacientes = $usuarioModel->listarPorTipo('paciente');

$mensagem = '';
if (isset($_SESSION['mensagem_sucesso'])) {
    $mensagem = '<div class="alert success">' . $_SESSION['mensagem_sucesso'] . '</div>';
    unset($_SESSION['mensagem_sucesso']);
}

if (isset($_SESSION['mensagem_erro'])) {
    $mensagem = '<div class="alert error">' . $_SESSION['mensagem_erro'] . '</div>';
    unset($_SESSION['mensagem_erro']);
}

// Processar agendamento
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $paciente_id = $_POST['paciente_id'];
    $data_agendamento = $_POST['data_agendamento'];
    $motivo = $_POST['motivo'];
    
    // Verificar disponibilidade
    if ($consultaModel->verificarDisponibilidade($_SESSION['usuario_id'], $data_agendamento)) {
        if ($consultaModel->agendarConsulta($paciente_id, $_SESSION['usuario_id'], $data_agendamento, $motivo)) {
            // Criar notificação para o paciente
            $paciente = $usuarioModel->buscarPorId($paciente_id);
            $data_formatada = date('d/m/Y H:i', strtotime($data_agendamento));
            $mensagem_notificacao = "Consulta agendada para $data_formatada com Dr. " . $_SESSION['usuario_nome'];
            
            $notificacaoModel->criarNotificacao($paciente_id, $mensagem_notificacao, 'consulta');
            
            $_SESSION['mensagem_sucesso'] = "Consulta agendada com sucesso! O paciente foi notificado.";
            header('Location: agendar_consulta.php');
            exit();
        } else {
            $_SESSION['mensagem_erro'] = "Erro ao agendar consulta.";
        }
    } else {
        $_SESSION['mensagem_erro'] = "Horário indisponível. Por favor, escolha outro horário.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Consulta - Gestão Hospitalar</title>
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
            <a href="notificacoes.php">Notificações</a>
        </div>

        <h2>Agendar Nova Consulta</h2>
        
        <?php echo $mensagem; ?>
        
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="paciente_id">Paciente:</label>
                    <select name="paciente_id" id="paciente_id" required>
                        <option value="">Selecione o paciente</option>
                        <?php foreach ($pacientes as $paciente): ?>
                            <option value="<?php echo $paciente['id']; ?>">
                                <?php echo htmlspecialchars($paciente['nome']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="data_agendamento">Data e Hora:</label>
                    <input type="datetime-local" name="data_agendamento" id="data_agendamento" required 
                           min="<?php echo date('Y-m-d\TH:i'); ?>">
                </div>
                
                <div class="form-group">
                    <label for="motivo">Motivo da Consulta:</label>
                    <textarea name="motivo" id="motivo" rows="3" placeholder="Descreva o motivo da consulta"></textarea>
                </div>
                
                <button type="submit">Agendar Consulta</button>
            </form>
        </div>
    </div>
</body>
</html>