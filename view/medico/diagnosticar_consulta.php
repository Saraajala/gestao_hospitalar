<?php
require_once '../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'medico') {
    header('Location: ../login.php');
    exit();
}

require_once '../../model/ConsultaModel.php';
require_once '../../model/DiagnosticoModel.php';

$consultaModel = new ConsultaModel($pdo);
$diagnosticoModel = new DiagnosticoModel($pdo);

// Obter área de atuação do médico
$area_medico = null;
$sql_medico = "SELECT area_atuacao_id FROM usuarios WHERE id = :medico_id";
$stmt_medico = $pdo->prepare($sql_medico);
$stmt_medico->execute(['medico_id' => $_SESSION['usuario_id']]);
$medico = $stmt_medico->fetch();
$area_medico = $medico['area_atuacao_id'];

// Obter diagnósticos da área do médico
$diagnosticos = [];
if ($area_medico) {
    $diagnosticos = $diagnosticoModel->listarPorArea($area_medico);
}

$consultas_para_diagnostico = $consultaModel->listarParaDiagnostico($_SESSION['usuario_id']);

if (isset($_POST['adicionar_diagnostico'])) {
    $consulta_id = $_POST['consulta_id'];
    $diagnostico_id = $_POST['diagnostico_id'];
    $data_retorno = $_POST['data_retorno'];
    
    $diagnostico = $diagnosticoModel->buscarPorId($diagnostico_id);
    
    if ($diagnostico) {
        $diagnostico_texto = $diagnostico['codigo'] . ' - ' . $diagnostico['descricao'];
        
        if ($consultaModel->adicionarDiagnostico($consulta_id, $diagnostico_texto)) {
            // Agendar retorno se informado
            if (!empty($data_retorno)) {
                $consultaModel->agendarRetorno($consulta_id, $data_retorno);
            }
            
            $_SESSION['mensagem_sucesso'] = "Diagnóstico adicionado com sucesso!" . 
                (!empty($data_retorno) ? " Retorno agendado." : "");
            header('Location: diagnosticar_consulta.php');
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Diagnosticar Consultas - Gestão Hospitalar</title>
</head>
<body>
    <h1>Diagnosticar Consultas</h1>
    
    <h2>Consultas Realizadas (Aguardando Diagnóstico)</h2>
    <?php foreach ($consultas_para_diagnostico as $consulta): ?>
        <form method="POST">
            <h3>Paciente: <?php echo $consulta['paciente_nome']; ?></h3>
            <p>Realizada em: <?php echo date('d/m/Y H:i', strtotime($consulta['realizada_em'])); ?></p>
            
            <strong>Laudo:</strong>
            <p><?php echo nl2br($consulta['laudo']); ?></p>
            
            <label>Selecionar Diagnóstico:</label>
            <select name="diagnostico_id" required>
                <option value="">Selecione o diagnóstico</option>
                <?php foreach ($diagnosticos as $diag): ?>
                    <option value="<?php echo $diag['id']; ?>">
                        <?php echo $diag['codigo'] . ' - ' . $diag['descricao']; ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>
            
            <label>Agendar Retorno (opcional):</label>
            <input type="date" name="data_retorno" min="<?php echo date('Y-m-d'); ?>"><br><br>
            
            <input type="hidden" name="consulta_id" value="<?php echo $consulta['id']; ?>">
            <button type="submit" name="adicionar_diagnostico">✅ Adicionar Diagnóstico</button>
        </form>
        <hr>
    <?php endforeach; ?>
</body>
</html>