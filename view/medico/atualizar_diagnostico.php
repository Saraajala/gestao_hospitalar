<?php
require_once '../../config.php';
session_start();

// Verificar se está logado e é médico
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'medico') {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once '../../model/ConsultaModel.php';
    
    $consulta_id = $_POST['consulta_id'];
    $diagnostico = trim($_POST['diagnostico']);
    $data_retorno = isset($_POST['data_retorno']) ? trim($_POST['data_retorno']) : null;
    
    $consultaModel = new ConsultaModel($pdo);
    
    // Escolher o método baseado nos dados fornecidos
    if ($data_retorno) {
        $sucesso = $consultaModel->atualizarDiagnosticoERetorno($consulta_id, $diagnostico, $data_retorno);
    } else {
        $sucesso = $consultaModel->atualizarDiagnostico($consulta_id, $diagnostico);
    }
    
    if ($sucesso) {
        $_SESSION['mensagem_sucesso'] = "Diagnóstico atualizado com sucesso!" . 
                                       ($data_retorno ? " Retorno agendado." : "");
    } else {
        $_SESSION['mensagem_erro'] = "Erro ao atualizar diagnóstico. Verifique se a consulta foi realizada.";
    }
}

// Redirecionar de volta para a página de consultas
header('Location: consultas.php');
exit();
?>