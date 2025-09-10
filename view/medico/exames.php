<?php
// view/medico/exames.php
require_once __DIR__ . '/../../config.php';

// Verificar se está logado e é médico
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'medico') {
    header('Location: ../login.php');
    exit();
}

require_once __DIR__ . '/../../controller/MedicoController.php';
require_once __DIR__ . '/../../model/MedicoModel.php';
require_once __DIR__ . '/../../model/UsuarioModel.php';


$medicoModel = new MedicoModel($pdo);
$usuarioModel = new UsuarioModel($pdo);
$controller = new MedicoController($pdo);

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mensagem = $controller->agendarExame();
}

$pacientes = $medicoModel->listarPacientes();
$tiposExame = $medicoModel->listarTiposExame();
$exames = $medicoModel->listarExames($_SESSION['usuario_id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exames - Gestão Hospitalar</title>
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
    
    <h2>Agendar Exame</h2>
    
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
            <label>Tipo de Exame:</label>
            <select name="tipo_exame_id" required>
                <?php foreach ($tiposExame as $exame): ?>
                    <option value="<?php echo $exame['id']; ?>"><?php echo $exame['nome']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div>
            <label>Data e Hora:</label>
            <input type="datetime-local" name="data_agendamento" required>
        </div>
        
        <div>
            <button type="submit">Agendar Exame</button>
        </div>
    </form>
    
    <h2>Exames Agendados</h2>
    
    <table border="1">
        <tr>
            <th>Paciente</th>
            <th>Tipo de Exame</th>
            <th>Data</th>
            <th>Coleta</th>
            <th>Análise</th>
            <th>Laudo</th>
            <th>Estado</th>
            <th>Ações</th>
        </tr>
        
        <?php foreach ($exames as $exame): ?>
        <tr>
            <td><?php echo $exame['paciente_nome']; ?></td>
            <td><?php echo $exame['tipo_exame']; ?></td>
            <td><?php echo $exame['data_agendamento']; ?></td>
            <td><?php echo $exame['coleta']; ?></td>
            <td><?php echo $exame['analise']; ?></td>
            <td><?php echo $exame['laudo'] ? 'Sim' : 'Não'; ?></td>
            <td><?php echo $exame['estado_paciente']; ?></td>
            <td>
                <a href="editar_exame.php?id=<?php echo $exame['id']; ?>">Editar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>