<?php
class ConsultaModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listarPorPaciente($paciente_id) {
        $sql = "SELECT c.*, u.nome as medico_nome, u.area_atuacao 
                FROM consultas c 
                JOIN usuarios u ON c.medico_id = u.id 
                WHERE c.paciente_id = :paciente_id 
                ORDER BY c.data_agendamento DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['paciente_id' => $paciente_id]);
        return $stmt->fetchAll();
    }

    public function verificarDisponibilidade($medico_id, $data_agendamento) {
        $sql = "SELECT COUNT(*) as total FROM consultas 
                WHERE medico_id = :medico_id AND data_agendamento = :data_agendamento";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'medico_id' => $medico_id,
            'data_agendamento' => $data_agendamento
        ]);
        $result = $stmt->fetch();
        return $result['total'] == 0;
    }

    public function buscarProximas($data_inicio, $data_fim) {
    $sql = "SELECT c.*, u.nome as paciente_nome, m.nome as medico_nome 
            FROM consultas c 
            JOIN usuarios u ON c.paciente_id = u.id 
            JOIN usuarios m ON c.medico_id = m.id 
            WHERE c.data_agendamento BETWEEN :data_inicio AND :data_fim 
            AND c.status = 'agendada'";
    
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        'data_inicio' => $data_inicio,
        'data_fim' => $data_fim
    ]);
    return $stmt->fetchAll();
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
}
?>