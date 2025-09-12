<?php
require_once __DIR__ . '/../model/ConsultaModel.php';
require_once __DIR__ . '/../model/ExameModel.php';
require_once __DIR__ . '/../model/InternacaoModel.php';
require_once __DIR__ . '/../model/UsuarioModel.php';
require_once __DIR__ . '/../model/NotificacaoModel.php';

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
            
            if (!$this->consultaModel->verificarDisponibilidade($medico_id, $data_agendamento)) {
                return "Este horário já está reservado, selecione outro.";
            }

            try {
                $sucesso = $this->consultaModel->agendarConsulta(
                    $_SESSION['usuario_id'],
                    $medico_id,
                    $data_agendamento
                );
                
                if ($sucesso) {
                    return "Consulta agendada com sucesso!";
                } else {
                    return "Erro ao agendar consulta.";
                }
            } catch (Exception $e) {
                return "Erro: " . $e->getMessage();
            }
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
        if (!$this->notificacaoModel) {
            return;
        }

        $usuario_id = $_SESSION['usuario_id'];
        $agora = date('Y-m-d H:i:s');
        $amanha = date('Y-m-d H:i:s', strtotime('+24 hours'));
        
        try {
            $consultas_proximas = $this->consultaModel->buscarProximasPorPaciente($usuario_id, $agora, $amanha);
            foreach ($consultas_proximas as $consulta) {
                $existe_notificacao = $this->notificacaoModel->verificarNotificacaoExistente(
                    $usuario_id, 
                    'lembrete_consulta_' . $consulta['id']
                );
                
                if (!$existe_notificacao) {
                    $mensagem = "Lembrete: Consulta agendada para " . 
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
        } catch (Exception $e) {
            // Ignora erros
        }
    }
}
?>