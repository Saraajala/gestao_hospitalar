<?php
require_once '../../config.php';

// Verificar se está logado e é médico
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'medico') {
    header('Location: ../login.php');
    exit();
}

require_once '../../controller/MedicoController.php';
require_once '../../model/MedicoModel.php';

$medicoModel = new MedicoModel($pdo);
$controller = new MedicoController($pdo);

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mensagem = $controller->agendarConsulta();
}

$pacientes = $medicoModel->listarPacientes();
$consultas = $medicoModel->listarConsultas($_SESSION['usuario_id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Consultas - Gestão Hospitalar</title>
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
    
    <h2>Agendar Consulta</h2>
    
    <?php if ($mensagem): ?>
        <div><?php echo $mensagem; ?></div>
    <?php endif; ?>
    
    <form method="post">
        <div>
            <label>Paciente:</label>
            <select name="paciente_id" required>
                <?php foreach ($pacientes as $paciente): ?>
                    <option value="<?php echo $paciente['id']; ?>"><?php echo $paciente['nome']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div>
            <label>Motivo:</label>
            <select name="motivo" required>
                <option value="laudo_pronto">Laudo Pronto</option>
                <option value="exame_rotina">Exame de Rotina</option>
                <option value="retorno">Retorno</option>
                <option value="outro">Outro</option>
            </select>
        </div>
        
        <div>
            <label>Data e Hora:</label>
            <input type="datetime-local" name="data_agendamento" required>
        </div>
        
        <div>
            <button type="submit">Agendar Consulta</button>
        </div>
    </form>
    
    <h2>Consultas Agendadas</h2>
    
    <table border="1">
        <tr>
            <th>Paciente</th>
            <th>Data</th>
            <th>Motivo</th>
            <th>Status</th>
        </tr>
        
        <?php foreach ($consultas as $consulta): ?>
        <tr>
            <td><?php echo $consulta['paciente_nome']; ?></td>
            <td><?php echo $consulta['data_agendamento']; ?></td>
            <td><?php echo $consulta['motivo']; ?></td>
            <td><?php echo $consulta['status']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>