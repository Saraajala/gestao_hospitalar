<?php
// controller/MedicoController.php
require_once __DIR__ . '/../model/MedicoModel.php';
require_once __DIR__ . '/../model/UsuarioModel.php';

class MedicoController {
    private $medicoModel;
    private $usuarioModel;
    private $pdo;

    public function __construct($pdo) {
        $this->medicoModel = new MedicoModel($pdo);
        $this->usuarioModel = new UsuarioModel($pdo);
    }

   public function agendarExame() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $dados = [
            'paciente_id' => $_POST['paciente_id'],
            'medico_id' => $_SESSION['usuario_id'],
            'tipo_exame_id' => $_POST['tipo_exame_id'],
            'data_agendamento' => $_POST['data_agendamento']
        ];

        if ($this->medicoModel->agendarExame($dados)) {
            // Notificar o paciente
            $paciente_id = $_POST['paciente_id'];
            $data_exame = date('d/m/Y H:i', strtotime($_POST['data_agendamento']));
            
            // Buscar nome do exame
            $tipo_exame = $this->medicoModel->buscarTipoExame($_POST['tipo_exame_id']);
            $mensagem = "Exame $tipo_exame agendado para $data_exame com Dr. " . $_SESSION['usuario_nome'];
            
            $this->medicoModel->criarNotificacaoPaciente($paciente_id, $mensagem, 'exame');
            
            return "Exame agendado com sucesso!";
        }
        return "Erro ao agendar exame.";
    }
    return null;
}

    public function atualizarExame() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $dados = [
                'coleta' => $_POST['coleta'],
                'analise' => $_POST['analise'],
                'laudo' => $_POST['laudo'],
                'estado_paciente' => $_POST['estado_paciente']
            ];

            if ($this->medicoModel->atualizarExame($_POST['exame_id'], $dados)) {
                return "Exame atualizado com sucesso!";
            }
            return "Erro ao atualizar exame.";
        }
        return null;
    }

   public function agendarConsulta() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $dados = [
            'paciente_id' => $_POST['paciente_id'],
            'medico_id' => $_SESSION['usuario_id'],
            'data_agendamento' => $_POST['data_agendamento'],
            'motivo' => $_POST['motivo']
        ];

        if ($this->medicoModel->agendarConsulta($dados)) {
            // Notificar o paciente
            $paciente_id = $_POST['paciente_id'];
            $data_consulta = date('d/m/Y H:i', strtotime($_POST['data_agendamento']));
            $mensagem = "Consulta agendada para $data_consulta com Dr. " . $_SESSION['usuario_nome'];
            
            $this->medicoModel->criarNotificacaoPaciente($paciente_id, $mensagem, 'consulta');
            
            return "Consulta agendada com sucesso!";
        }
        return "Erro ao agendar consulta.";
    }
    return null;
}

    public function internarPaciente() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $dados = [
                'paciente_id' => $_POST['paciente_id'],
                'medico_id' => $_SESSION['usuario_id'],
                'ala' => $_POST['ala'],
                'leito' => $_POST['leito'],
                'estado_paciente' => $_POST['estado_paciente']
            ];

            if ($this->medicoModel->internarPaciente($dados)) {
                return "Paciente internado com sucesso!";
            }
            return "Erro ao internar paciente.";
        }
        return null;
    }

    public function darAlta() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['dar_alta'])) {
        $internacao_id = $_POST['internacao_id'];
        
        if ($this->medicoModel->darAlta($internacao_id)) {
            // Buscar informações da internação para notificação
            $sql = "SELECT i.*, u.nome as paciente_nome 
                    FROM internacoes i 
                    JOIN usuarios u ON i.paciente_id = u.id 
                    WHERE i.id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id' => $internacao_id]);
            $internacao = $stmt->fetch();
            
            if ($internacao) {
                $mensagem = "Paciente " . $internacao['paciente_nome'] . 
                           " recebeu alta. Leito " . $internacao['ala'] . 
                           "-" . $internacao['leito'] . " em limpeza.";
                
                // Notificar equipe de limpeza (simulação)
                error_log($mensagem);
            }
            
            return "Alta dada com sucesso! Leito entrará em limpeza automática.";
        }
        return "Erro ao dar alta.";
    }
    return null;
}

    public function buscarExame($exame_id) {
        return $this->medicoModel->buscarExame($exame_id);
    }
}
?>