<?php
require_once '../model/ConsultaModel.php';
require_once '../model/ExameModel.php';
require_once '../model/InternacaoModel.php';
require_once '../model/UsuarioModel.php';

class PacienteController {
    private $consultaModel;
    private $exameModel;
    private $internacaoModel;
    private $usuarioModel;
    private $notificacaoModel;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->consultaModel = new ConsultaModel($pdo);
        $this->exameModel = new ExameModel($pdo);
        $this->internacaoModel = new InternacaoModel($pdo);
        $this->usuarioModel = new UsuarioModel($pdo);
        
        // Tentar criar o model de notificações, mas não falhar se a tabela não existir
        try {
            $this->notificacaoModel = new NotificacaoModel($pdo);
        } catch (Exception $e) {
            $this->notificacaoModel = null;
        }
    }

    public function agendarConsulta() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $medico_id = $_POST['medico_id'];
            $data_agendamento = $_POST['data_agendamento'];
            
            // Verificar se o horário está disponível
            if (!$this->consultaModel->verificarDisponibilidade($medico_id, $data_agendamento)) {
                return "Este horário já está reservado, selecione outro.";
            }

            // Simular agendamento (você precisará implementar isso)
            return "Consulta agendada com sucesso! (Simulação)";
        }
        return null;
    }

    public function getConsultas() {
        return $this->consultaModel->listarPorPaciente($_SESSION['usuario_id']);
    }

    public function getExames() {
        return $this->exameModel->listarPorPaciente($_SESSION['usuario_id']);
    }

    public function getInternacoes() {
        return $this->internacaoModel->listarPorPaciente($_SESSION['usuario_id']);
    }

    public function getMedicos() {
        return $this->usuarioModel->listarMedicos();
    }

    public function getNotificacoes() {
        if (!$this->notificacaoModel) {
            return [];
        }
        return $this->notificacaoModel->listarPorUsuario($_SESSION['usuario_id']);
    }

    public function marcarNotificacaoLida($notificacao_id) {
        if (!$this->notificacaoModel) {
            return false;
        }
        return $this->notificacaoModel->marcarComoLida($notificacao_id);
    }

    public function getNotificacoesNaoLidas() {
        if (!$this->notificacaoModel) {
            return 0;
        }
        return $this->notificacaoModel->getNaoLidas($_SESSION['usuario_id']);
    }

    public function verificarLembretes() {
        // Se não tem model de notificações, não faz nada
        if (!$this->notificacaoModel) {
            return;
        }

        $usuario_id = $_SESSION['usuario_id'];
        
        // Buscar consultas que acontecerão em até 24 horas
        $agora = date('Y-m-d H:i:s');
        $amanha = date('Y-m-d H:i:s', strtotime('+24 hours'));
        
        try {
            $consultas_proximas = $this->consultaModel->buscarProximasPorPaciente($usuario_id, $agora, $amanha);
            foreach ($consultas_proximas as $consulta) {
                // Verificar se já existe notificação para esta consulta
                $existe_notificacao = $this->notificacaoModel->verificarNotificacaoExistente(
                    $usuario_id, 
                    'lembrete_consulta_' . $consulta['id']
                );
                
                if (!$existe_notificacao) {
                    $mensagem = "Lembrete: Você tem uma consulta agendada para " . 
                                date('d/m/Y H:i', strtotime($consulta['data_agendamento'])) . 
                                " com Dr. " . $consulta['medico_nome'];
                    
                    $this->notificacaoModel->criarNotificacao(
                        $usuario_id, 
                        $mensagem, 
                        'lembrete_consulta',
                        'lembrete_consulta_' . $consulta['id']
                    );
                }
            }
            
            // Buscar exames que acontecerão em até 24 horas
            $exames_proximos = $this->exameModel->buscarProximosPorPaciente($usuario_id, $agora, $amanha);
            foreach ($exames_proximos as $exame) {
                // Verificar se já existe notificação para este exame
                $existe_notificacao = $this->notificacaoModel->verificarNotificacaoExistente(
                    $usuario_id, 
                    'lembrete_exame_' . $exame['id']
                );
                
                if (!$existe_notificacao) {
                    $mensagem = "Lembrete: Você tem um exame de " . $exame['tipo_exame'] . 
                                " agendado para " . date('d/m/Y H:i', strtotime($exame['data_agendamento'])) . 
                                " com Dr. " . $exame['medico_nome'];
                    
                    $this->notificacaoModel->criarNotificacao(
                        $usuario_id, 
                        $mensagem, 
                        'lembrete_exame',
                        'lembrete_exame_' . $exame['id']
                    );
                }
            }
        } catch (Exception $e) {
            // Ignora erros para não quebrar a aplicação
        }
    }
}
?>