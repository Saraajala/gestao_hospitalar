<?php
require_once '../config.php';
require_once '../model/NotificacaoModel.php';
require_once '../model/ConsultaModel.php';
require_once '../model/ExameModel.php';

// Conectar ao banco
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

$notificacaoModel = new NotificacaoModel($pdo);
$consultaModel = new ConsultaModel($pdo);
$exameModel = new ExameModel($pdo);

// Buscar consultas que acontecerão em até 24 horas
$agora = date('Y-m-d H:i:s');
$amanha = date('Y-m-d H:i:s', strtotime('+24 hours'));

$consultas_proximas = $consultaModel->buscarProximas($agora, $amanha);
foreach ($consultas_proximas as $consulta) {
    $mensagem = "Lembrete: Você tem uma consulta agendada para " . 
                date('d/m/Y H:i', strtotime($consulta['data_agendamento'])) . 
                " com Dr. " . $consulta['medico_nome'];
    
    $notificacaoModel->criarNotificacao($consulta['paciente_id'], $mensagem, 'lembrete_consulta');
}

// Buscar exames que acontecerão em até 24 horas
$exames_proximos = $exameModel->buscarProximos($agora, $amanha);
foreach ($exames_proximos as $exame) {
    $mensagem = "Lembrete: Você tem um exame de " . $exame['tipo_exame'] . 
                " agendado para " . date('d/m/Y H:i', strtotime($exame['data_agendamento'])) . 
                " com Dr. " . $exame['medico_nome'];
    
    $notificacaoModel->criarNotificacao($exame['paciente_id'], $mensagem, 'lembrete_exame');
}

echo "Lembretes enviados com sucesso!";
?>