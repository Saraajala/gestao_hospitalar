<?php
class ConsultaModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

public function agendarConsulta($paciente_id, $medico_id, $data_agendamento, $motivo = null) {
    $sql = "INSERT INTO consultas (paciente_id, medico_id, data_agendamento, motivo, status) 
            VALUES (:paciente_id, :medico_id, :data_agendamento, :motivo, 'agendada')";
    
    $stmt = $this->pdo->prepare($sql);
    return $stmt->execute([
        'paciente_id' => $paciente_id,
        'medico_id' => $medico_id,
        'data_agendamento' => $data_agendamento,
        'motivo' => $motivo
    ]);
}

 public function listarPorTipo($tipo) {
        $sql = "SELECT id, nome, email FROM usuarios WHERE tipo = :tipo ORDER BY nome";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['tipo' => $tipo]);
        return $stmt->fetchAll();
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function realizarConsulta($consulta_id, $laudo) {
        $sql = "UPDATE consultas SET status = 'realizada', data_realizacao = NOW(), realizada_em = NOW(), laudo = :laudo 
                WHERE id = :consulta_id AND status = 'agendada'";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'consulta_id' => $consulta_id,
            'laudo' => $laudo
        ]);
    }

    public function adicionarDiagnostico($consulta_id, $diagnostico) {
        $sql = "UPDATE consultas SET diagnostico = :diagnostico 
                WHERE id = :consulta_id AND status = 'realizada' AND laudo IS NOT NULL";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'consulta_id' => $consulta_id,
            'diagnostico' => $diagnostico
        ]);
    }

    public function agendarRetorno($consulta_id, $data_retorno) {
        $sql = "UPDATE consultas SET retorno_agendado = :data_retorno 
                WHERE id = :consulta_id AND status = 'realizada'";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'consulta_id' => $consulta_id,
            'data_retorno' => $data_retorno
        ]);
    }

    public function listarParaRealizacao($medico_id) {
        $sql = "SELECT c.*, u.nome as paciente_nome 
                FROM consultas c 
                JOIN usuarios u ON c.paciente_id = u.id 
                WHERE c.medico_id = :medico_id AND c.status = 'agendada'
                ORDER BY c.data_agendamento ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['medico_id' => $medico_id]);
        return $stmt->fetchAll();
    }

    public function listarParaDiagnostico($medico_id) {
        $sql = "SELECT c.*, u.nome as paciente_nome 
                FROM consultas c 
                JOIN usuarios u ON c.paciente_id = u.id 
                WHERE c.medico_id = :medico_id AND c.status = 'realizada' 
                AND c.laudo IS NOT NULL AND c.diagnostico IS NULL
                ORDER BY c.realizada_em DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['medico_id' => $medico_id]);
        return $stmt->fetchAll();
    }

    public function listarPorPaciente($paciente_id) {
        $sql = "SELECT c.id, c.paciente_id, c.medico_id, c.data_agendamento, c.status, c.created_at,
                       c.motivo, c.diagnostico, c.laudo, c.retorno_agendado,
                       u.nome as medico_nome, a.nome as especialidade 
                FROM consultas c 
                JOIN usuarios u ON c.medico_id = u.id 
                LEFT JOIN area_atuacao a ON u.area_atuacao_id = a.id 
                WHERE c.paciente_id = :paciente_id 
                ORDER BY c.data_agendamento DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['paciente_id' => $paciente_id]);
        return $stmt->fetchAll();
    }

    public function listarConsultasMedico($medico_id, $status = null) {
        $sql = "SELECT c.*, u.nome as paciente_nome, m.area_atuacao_id
                FROM consultas c 
                JOIN usuarios u ON c.paciente_id = u.id 
                JOIN usuarios m ON c.medico_id = m.id 
                WHERE c.medico_id = :medico_id";
        
        if ($status) {
            $sql .= " AND c.status = :status";
        }
        
        $sql .= " ORDER BY c.data_agendamento DESC";
        
        $stmt = $this->pdo->prepare($sql);
        
        $params = ['medico_id' => $medico_id];
        if ($status) {
            $params['status'] = $status;
        }
        
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function verificarDisponibilidade($medico_id, $data_agendamento) {
        $sql = "SELECT COUNT(*) as total FROM consultas 
                WHERE medico_id = :medico_id AND data_agendamento = :data_agendamento 
                AND status = 'agendada'";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'medico_id' => $medico_id,
            'data_agendamento' => $data_agendamento
        ]);
        $result = $stmt->fetch();
        return $result['total'] == 0;
    }

    public function buscarProximasPorPaciente($paciente_id, $data_inicio, $data_fim) {
        $sql = "SELECT c.*, m.nome as medico_nome 
                FROM consultas c 
                JOIN usuarios m ON c.medico_id = m.id 
                WHERE c.paciente_id = :paciente_id 
                AND c.data_agendamento BETWEEN :data_inicio AND :data_fim 
                AND c.status = 'agendada'";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'paciente_id' => $paciente_id,
            'data_inicio' => $data_inicio,
            'data_fim' => $data_fim
        ]);
        return $stmt->fetchAll();
    }

    public function obterConsultaPorId($consulta_id) {
        $sql = "SELECT c.*, u.nome as paciente_nome, m.nome as medico_nome, m.area_atuacao_id
                FROM consultas c 
                JOIN usuarios u ON c.paciente_id = u.id 
                JOIN usuarios m ON c.medico_id = m.id 
                WHERE c.id = :consulta_id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['consulta_id' => $consulta_id]);
        return $stmt->fetch();
    }

    public function cancelarConsulta($consulta_id) {
        $sql = "UPDATE consultas SET status = 'cancelada' WHERE id = :consulta_id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['consulta_id' => $consulta_id]);
    }

    public function buscarPorPeriodo($data_inicio, $data_fim, $medico_id = null) {
        $sql = "SELECT c.*, u.nome as paciente_nome, m.nome as medico_nome 
                FROM consultas c 
                JOIN usuarios u ON c.paciente_id = u.id 
                JOIN usuarios m ON c.medico_id = m.id 
                WHERE c.data_agendamento BETWEEN :data_inicio AND :data_fim";
        
        if ($medico_id) {
            $sql .= " AND c.medico_id = :medico_id";
        }
        
        $sql .= " ORDER BY c.data_agendamento ASC";
        
        $stmt = $this->pdo->prepare($sql);
        
        $params = [
            'data_inicio' => $data_inicio,
            'data_fim' => $data_fim
        ];
        
        if ($medico_id) {
            $params['medico_id'] = $medico_id;
        }
        
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

     public function atualizarConsulta($consulta_id, $dados) {
        // Campos permitidos para atualização
        $campos_permitidos = [
            'medico_id', 'data_agendamento', 'motivo', 
            'diagnostico', 'laudo', 'retorno_agendado', 'status'
        ];
        
        // Filtrar apenas os campos permitidos
        $dados_filtrados = array_filter($dados, function($key) use ($campos_permitidos) {
            return in_array($key, $campos_permitidos);
        }, ARRAY_FILTER_USE_KEY);
        
        // Se não há dados válidos para atualizar
        if (empty($dados_filtrados)) {
            return false;
        }
        
        // Construir a query dinamicamente
        $set_clause = [];
        $params = ['consulta_id' => $consulta_id];
        
        foreach ($dados_filtrados as $campo => $valor) {
            $set_clause[] = "$campo = :$campo";
            $params[$campo] = $valor;
        }
        
        $sql = "UPDATE consultas SET " . implode(', ', $set_clause) . " WHERE id = :consulta_id";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function atualizarDataConsulta($consulta_id, $data_agendamento) {
        $sql = "UPDATE consultas SET data_agendamento = :data_agendamento WHERE id = :consulta_id AND status = 'agendada'";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'consulta_id' => $consulta_id,
            'data_agendamento' => $data_agendamento
        ]);
    }

    public function atualizarMedicoConsulta($consulta_id, $medico_id) {
        $sql = "UPDATE consultas SET medico_id = :medico_id WHERE id = :consulta_id AND status = 'agendada'";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'consulta_id' => $consulta_id,
            'medico_id' => $medico_id
        ]);
    }

    public function atualizarMotivoConsulta($consulta_id, $motivo) {
        $sql = "UPDATE consultas SET motivo = :motivo WHERE id = :consulta_id";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'consulta_id' => $consulta_id,
            'motivo' => $motivo
        ]);
    }

    public function atualizarStatusConsulta($consulta_id, $status) {
        $status_permitidos = ['agendada', 'realizada', 'cancelada', 'confirmada'];
        
        if (!in_array($status, $status_permitidos)) {
            return false;
        }
        
        $sql = "UPDATE consultas SET status = :status WHERE id = :consulta_id";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'consulta_id' => $consulta_id,
            'status' => $status
        ]);
    }

     public function atualizarDiagnostico($consulta_id, $diagnostico) {
        // Verificar se a consulta existe e está com status 'realizada'
        $sql_check = "SELECT id, status FROM consultas WHERE id = :consulta_id";
        $stmt_check = $this->pdo->prepare($sql_check);
        $stmt_check->execute(['consulta_id' => $consulta_id]);
        $consulta = $stmt_check->fetch();
        
        if (!$consulta) {
            error_log("Consulta não encontrada: $consulta_id");
            return false;
        }
        
        if ($consulta['status'] != 'realizada') {
            error_log("Consulta não está realizada. Status: " . $consulta['status']);
            return false;
        }
        
        // Atualizar o diagnóstico
        $sql = "UPDATE consultas SET diagnostico = :diagnostico WHERE id = :consulta_id";
        
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute([
            'consulta_id' => $consulta_id,
            'diagnostico' => $diagnostico
        ]);
        
        return $result;
    }

    public function atualizarDiagnosticoComLaudo($consulta_id, $diagnostico) {
        // Verificar se a consulta existe, está realizada e tem laudo
        $sql_check = "SELECT id, status, laudo FROM consultas WHERE id = :consulta_id";
        $stmt_check = $this->pdo->prepare($sql_check);
        $stmt_check->execute(['consulta_id' => $consulta_id]);
        $consulta = $stmt_check->fetch();
        
        if (!$consulta) {
            error_log("Consulta não encontrada: $consulta_id");
            return false;
        }
        
        if ($consulta['status'] != 'realizada') {
            error_log("Consulta não está realizada. Status: " . $consulta['status']);
            return false;
        }
        
        if (empty($consulta['laudo'])) {
            error_log("Consulta não possui laudo para adicionar diagnóstico");
            return false;
        }
        
        // Atualizar o diagnóstico
        $sql = "UPDATE consultas SET diagnostico = :diagnostico WHERE id = :consulta_id";
        
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute([
            'consulta_id' => $consulta_id,
            'diagnostico' => $diagnostico
        ]);
        
        return $result;
    }

    public function atualizarDiagnosticoERetorno($consulta_id, $diagnostico, $data_retorno = null) {
        // Verificar se a consulta existe e está realizada
        $sql_check = "SELECT id, status FROM consultas WHERE id = :consulta_id";
        $stmt_check = $this->pdo->prepare($sql_check);
        $stmt_check->execute(['consulta_id' => $consulta_id]);
        $consulta = $stmt_check->fetch();
        
        if (!$consulta) {
            error_log("Consulta não encontrada: $consulta_id");
            return false;
        }
        
        if ($consulta['status'] != 'realizada') {
            error_log("Consulta não está realizada. Status: " . $consulta['status']);
            return false;
        }
        
        // Preparar a query base
        $sql = "UPDATE consultas SET diagnostico = :diagnostico";
        $params = [
            'consulta_id' => $consulta_id,
            'diagnostico' => $diagnostico
        ];
        
        // Adicionar retorno se fornecido
        if ($data_retorno) {
            $sql .= ", retorno_agendado = :data_retorno";
            $params['data_retorno'] = $data_retorno;
        }
        
        $sql .= " WHERE id = :consulta_id";
        
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute($params);
        
        return $result;
    }

}
?>