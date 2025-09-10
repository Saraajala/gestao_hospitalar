<?php
require_once '../../config.php';

// Verificar se está logado e é paciente
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'paciente') {
    header('Location: ../login.php');
    exit();
}

require_once '../../controller/PacienteController.php';
$controller = new PacienteController($pdo);

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mensagem = $controller->agendarConsulta();
}

$medicos = $controller->getMedicos();
$consultas = $controller->getConsultas();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Consultas - Gestão Hospitalar</title>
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
        <a href="historico.php">Histórico</a>
    </div>
    
    <h2>Agendar Consulta</h2>
    
    <?php if ($mensagem): ?>
        <div><?php echo $mensagem; ?></div>
    <?php endif; ?>
    
    <form method="post">
        <div>
            <label>Médico:</label>
            <select name="medico_id" required>
                <?php foreach ($medicos as $medico): ?>
                    <option value="<?php echo $medico['id']; ?>">
                        Dr. <?php echo $medico['nome']; ?> - <?php echo $medico['area_atuacao']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div>
            <label>Motivo:</label>
            <select name="motivo" required>
                <option value="consulta_rotina">Consulta de Rotina</option>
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
    
    <h2>Minhas Consultas</h2>
    
    <table border="1">
        <tr>
            <th>Médico</th>
            <th>Data</th>
            <th>Motivo</th>
            <th>Status</th>
        </tr>
        
        <?php foreach ($consultas as $consulta): ?>
        <tr>
            <td>Dr. <?php echo $consulta['medico_nome']; ?></td>
            <td><?php echo $consulta['data_agendamento']; ?></td>
            <td><?php echo $consulta['motivo']; ?></td>
            <td><?php echo $consulta['status']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>