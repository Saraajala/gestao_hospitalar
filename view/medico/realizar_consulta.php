<?php
require_once '../../config.php';

// Verificar se está logado e é médico
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'medico') {
    header('Location: ../login.php');
    exit();
}

require_once '../../model/ConsultaModel.php';
require_once '../../model/UsuarioModel.php';
$consultaModel = new ConsultaModel($pdo);
$usuarioModel = new UsuarioModel($pdo);

$mensagem = '';
if (isset($_SESSION['mensagem_sucesso'])) {
    $mensagem = '<div class="alert success">' . $_SESSION['mensagem_sucesso'] . '</div>';
    unset($_SESSION['mensagem_sucesso']);
}

if (isset($_SESSION['mensagem_erro'])) {
    $mensagem = '<div class="alert error">' . $_SESSION['mensagem_erro'] . '</div>';
    unset($_SESSION['mensagem_erro']);
}

// Processar realização da consulta
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $consulta_id = $_POST['consulta_id'];
    $laudo = $_POST['laudo'];
    
    if ($consultaModel->realizarConsulta($consulta_id, $laudo)) {
        $_SESSION['mensagem_sucesso'] = "Consulta realizada e laudo emitido com sucesso!";
        header('Location: consultas.php');
        exit();
    } else {
        $_SESSION['mensagem_erro'] = "Erro ao realizar consulta.";
    }
}

// Buscar consulta específica se ID fornecido
$consulta = null;
if (isset($_GET['id'])) {
    $consulta = $consultaModel->obterConsultaPorId($_GET['id']);
    
    // Verificar se a consulta pertence ao médico e está agendada
    if (!$consulta || $consulta['medico_id'] != $_SESSION['usuario_id'] || $consulta['status'] != 'agendada') {
        $_SESSION['mensagem_erro'] = "Consulta não encontrada ou não disponível para realização.";
        header('Location: consultas.php');
        exit();
    }
    
    // Buscar informações completas do paciente
    $paciente = $usuarioModel->buscarPorId($consulta['paciente_id']);
    $consulta['paciente_info'] = $paciente;
    
    // Calcular idade do paciente
    if ($paciente['data_nascimento']) {
        $nascimento = new DateTime($paciente['data_nascimento']);
        $hoje = new DateTime();
        $consulta['idade_paciente'] = $hoje->diff($nascimento)->y;
    }
} else {
    $_SESSION['mensagem_erro'] = "Nenhuma consulta especificada.";
    header('Location: consultas.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Realizar Consulta - Gestão Hospitalar</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f5f5f5; color: #333; line-height: 1.6; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        header { background: #2c3e50; color: white; padding: 1rem; border-radius: 5px; margin-bottom: 20px; }
        .user-info { display: flex; justify-content: space-between; align-items: center; }
        .nav-menu { background: #34495e; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        .nav-menu a { color: white; text-decoration: none; margin-right: 15px; padding: 5px 10px; border-radius: 3px; }
        .nav-menu a:hover { background: #1abc9c; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .form-container { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .info-box { background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #3498db; }
        .patient-info { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group { margin: 20px 0; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #2c3e50; }
        textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px; min-height: 150px; }
        button { background: #3498db; color: white; border: none; padding: 12px 20px; border-radius: 4px; cursor: pointer; font-size: 16px; margin-right: 10px; }
        button:hover { background: #2980b9; }
        .btn-cancel { background: #95a5a6; }
        .btn-cancel:hover { background: #7f8c8d; }
        h2 { color: #2c3e50; margin-bottom: 20px; }
        strong { color: #2c3e50; }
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
            <a href="notificacoes.php">Notificações</a>
        </div>

        <h2>Realizar Consulta</h2>
        
        <?php echo $mensagem; ?>
        
        <div class="form-container">
            <!-- Informações do Paciente -->
            <div class="info-box">
                <h3>📋 Informações do Paciente</h3>
                <div class="patient-info">
                    <div>
                        <p><strong>Nome:</strong> <?php echo htmlspecialchars($consulta['paciente_info']['nome']); ?></p>
                        <p><strong>Idade:</strong> <?php echo isset($consulta['idade_paciente']) ? $consulta['idade_paciente'] . ' anos' : 'Não informada'; ?></p>
                        <p><strong>Data Nasc.:</strong> <?php echo $consulta['paciente_info']['data_nascimento'] ? date('d/m/Y', strtotime($consulta['paciente_info']['data_nascimento'])) : 'Não informada'; ?></p>
                    </div>
                    <div>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($consulta['paciente_info']['email']); ?></p>
                        <p><strong>Telefone:</strong> <?php echo htmlspecialchars($consulta['paciente_info']['telefone'] ?: 'Não informado'); ?></p>
                    </div>
                </div>
            </div>

            <!-- Informações da Consulta -->
            <div class="info-box">
                <h3>📅 Informações da Consulta</h3>
                <p><strong>Data e Hora:</strong> <?php echo date('d/m/Y H:i', strtotime($consulta['data_agendamento'])); ?></p>
                <p><strong>Motivo:</strong> <?php echo htmlspecialchars($consulta['motivo'] ?: 'Não informado'); ?></p>
            </div>
            
            <!-- Formulário do Laudo -->
            <form method="POST">
                <input type="hidden" name="consulta_id" value="<?php echo $consulta['id']; ?>">
                
                <div class="form-group">
                    <label for="laudo">📝 Laudo da Consulta:</label>
                    <textarea name="laudo" id="laudo" placeholder="Descreva detalhadamente o laudo da consulta, incluindo sintomas, exames realizados, observações e conduta médica..." required></textarea>
                </div>
                
                <div>
                    <button type="submit">✅ Finalizar Consulta e Emitir Laudo</button>
                    <a href="consultas.php" class="btn-cancel">❌ Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>