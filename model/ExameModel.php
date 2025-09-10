<?php
class ExameModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function buscarPorId($exame_id) {
        $sql = "SELECT e.*, u.nome as paciente_nome, t.nome as tipo_exame 
                FROM exames e 
                JOIN usuarios u ON e.paciente_id = u.id 
                JOIN tipos_exame t ON e.tipo_exame_id = t.id 
                WHERE e.id = :exame_id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['exame_id' => $exame_id]);
        return $stmt->fetch();
    }

    public function atualizar($exame_id, $dados) {
        $sql = "UPDATE exames SET coleta = :coleta, analise = :analise, 
                laudo = :laudo, estado_paciente = :estado_paciente 
                WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'id' => $exame_id,
            'coleta' => $dados['coleta'],
            'analise' => $dados['analise'],
            'laudo' => $dados['laudo'],
            'estado_paciente' => $dados['estado_paciente']
        ]);
    }

    public function listarPorPaciente($paciente_id) {
        $sql = "SELECT e.*, t.nome as tipo_exame, u.nome as medico_nome 
                FROM exames e 
                JOIN tipos_exame t ON e.tipo_exame_id = t.id 
                JOIN usuarios u ON e.medico_id = u.id 
                WHERE e.paciente_id = :paciente_id 
                ORDER BY e.data_agendamento DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['paciente_id' => $paciente_id]);
        return $stmt->fetchAll();
    }

    public function buscarProximos($data_inicio, $data_fim) {
    $sql = "SELECT e.*, u.nome as paciente_nome, m.nome as medico_nome, t.nome as tipo_exame 
            FROM exames e 
            JOIN usuarios u ON e.paciente_id = u.id 
            JOIN usuarios m ON e.medico_id = m.id 
            JOIN tipos_exame t ON e.tipo_exame_id = t.id 
            WHERE e.data_agendamento BETWEEN :data_inicio AND :data_fim";
    
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        'data_inicio' => $data_inicio,
        'data_fim' => $data_fim
    ]);
    return $stmt->fetchAll();
}

public function buscarProximosPorPaciente($paciente_id, $data_inicio, $data_fim) {
    $sql = "SELECT e.*, m.nome as medico_nome, t.nome as tipo_exame 
            FROM exames e 
            JOIN usuarios m ON e.medico_id = m.id 
            JOIN tipos_exame t ON e.tipo_exame_id = t.id 
            WHERE e.paciente_id = :paciente_id 
            AND e.data_agendamento BETWEEN :data_inicio AND :data_fim";
    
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