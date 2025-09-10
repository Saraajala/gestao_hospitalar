<?php
require_once '../../config.php';

// Verificar se está logado e é paciente
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'paciente') {
    header('Location: ../login.php');
    exit();
}

require_once '../../controller/PacienteController.php';
$controller = new PacienteController($pdo);

$consultas = $controller->getConsultas();
$exames = $controller->getExames();
$internacoes = $controller->getInternacoes();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Histórico - Gestão Hospitalar</title>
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
    
    <h2>Meu Histórico</h2>
    
    <h3>Consultas</h3>
    <?php if (count($consultas) > 0): ?>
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
    <?php else: ?>
        <p>Nenhuma consulta no histórico.</p>
    <?php endif; ?>
    
    <h3>Exames</h3>
    <?php if (count($exames) > 0): ?>
        <table border="1">
            <tr>
                <th>Tipo</th>
                <th>Data</th>
                <th>Médico</th>
                <th>Resultado</th>
            </tr>
            <?php foreach ($exames as $exame): ?>
            <tr>
                <td><?php echo $exame['tipo_exame']; ?></td>
                <td><?php echo $exame['data_agendamento']; ?></td>
                <td>Dr. <?php echo $exame['medico_nome']; ?></td>
                <td><?php echo $exame['laudo'] ? 'Disponível' : 'Pendente'; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Nenhum exame no histórico.</p>
    <?php endif; ?>
    
    <h3>Internações</h3>
    <?php if (count($internacoes) > 0): ?>
        <table border="1">
            <tr>
                <th>Médico</th>
                <th>Data Internação</th>
                <th>Data Alta</th>
                <th>Estado</th>
            </tr>
            <?php foreach ($internacoes as $internacao): ?>
            <tr>
                <td>Dr. <?php echo $internacao['medico_nome']; ?></td>
                <td><?php echo $internacao['data_internacao']; ?></td>
                <td><?php echo $internacao['data_alta'] ? $internacao['data_alta'] : 'Em andamento'; ?></td>
                <td><?php echo $internacao['estado_paciente']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Nenhuma internação no histórico.</p>
    <?php endif; ?>
</body>
</html>