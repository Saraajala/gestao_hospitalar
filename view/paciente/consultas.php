<?php
require_once '../../config.php';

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
    <style>
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .success { color: green; background: #d4edda; padding: 10px; border-radius: 5px; }
        .error { color: red; background: #f8d7da; padding: 10px; border-radius: 5px; }
        form { margin: 20px 0; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        label { display: block; margin: 10px 0 5px; font-weight: bold; }
        select, input { padding: 8px; width: 100%; max-width: 300px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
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
        <div class="<?php echo strpos($mensagem, 'sucesso') !== false ? 'success' : 'error'; ?>">
            <?php echo $mensagem; ?>
        </div>
    <?php endif; ?>
    
    <form method="post">
        <div>
            <label>Médico:</label>
            <select name="medico_id" required>
                <option value="">Selecione um médico</option>
                <?php foreach ($medicos as $medico): ?>
                    <option value="<?php echo $medico['id']; ?>">
                        Dr. <?php echo $medico['nome']; ?> - <?php echo $medico['area_atuacao']; ?>
                    </option>
                <?php endforeach; ?>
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
    
    <?php if (empty($consultas)): ?>
        <p>Nenhuma consulta agendada.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Médico</th>
                <th>Especialidade</th>
                <th>Data</th>
                <th>Status</th>
            </tr>
            <?php foreach ($consultas as $consulta): ?>
                <tr>
                    <td>Dr. <?php echo $consulta['medico_nome']; ?></td>
                    <td><?php echo $consulta['especialidade']; ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($consulta['data_agendamento'])); ?></td>
                    <td><?php echo $consulta['status']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>