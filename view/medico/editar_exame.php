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

// Buscar exame
$exame_id = $_GET['id'] ?? null;
if (!$exame_id) {
    header('Location: exames.php');
    exit();
}

$exame = $controller->buscarExame($exame_id);
if (!$exame) {
    header('Location: exames.php');
    exit();
}

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mensagem = $controller->atualizarExame();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Exame - Gestão Hospitalar</title>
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
    
    <h2>Editar Exame</h2>
    
    <?php if ($mensagem): ?>
        <div><?php echo $mensagem; ?></div>
    <?php endif; ?>
    
    <form method="post">
        <input type="hidden" name="exame_id" value="<?php echo $exame['id']; ?>">
        
        <div>
            <label>Paciente:</label>
            <input type="text" value="<?php echo $exame['paciente_nome']; ?>" disabled>
        </div>
        
        <div>
            <label>Tipo de Exame:</label>
            <input type="text" value="<?php echo $exame['tipo_exame']; ?>" disabled>
        </div>
        
        <div>
            <label>Data:</label>
            <input type="text" value="<?php echo $exame['data_agendamento']; ?>" disabled>
        </div>
        
        <div>
            <label>Coleta:</label>
            <select name="coleta" required>
                <option value="pendente" <?php echo $exame['coleta'] == 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                <option value="realizada" <?php echo $exame['coleta'] == 'realizada' ? 'selected' : ''; ?>>Realizada</option>
            </select>
        </div>
        
        <div>
            <label>Análise:</label>
            <select name="analise" required>
                <option value="pendente" <?php echo $exame['analise'] == 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                <option value="realizada" <?php echo $exame['analise'] == 'realizada' ? 'selected' : ''; ?>>Realizada</option>
            </select>
        </div>
        
        <div>
            <label>Laudo:</label>
            <textarea name="laudo"><?php echo $exame['laudo']; ?></textarea>
        </div>
        
        <div>
            <label>Estado do Paciente:</label>
            <select name="estado_paciente" required>
                <option value="normal" <?php echo $exame['estado_paciente'] == 'normal' ? 'selected' : ''; ?>>Normal</option>
                <option value="risco" <?php echo $exame['estado_paciente'] == 'risco' ? 'selected' : ''; ?>>Risco</option>
            </select>
        </div>
        
        <div>
            <button type="submit">Atualizar Exame</button>
            <a href="exames.php">Cancelar</a>
        </div>
    </form>
</body>
</html>