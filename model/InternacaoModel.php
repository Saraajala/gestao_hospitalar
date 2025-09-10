<?php
class InternacaoModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listarPorPaciente($paciente_id) {
        $sql = "SELECT i.*, u.nome as medico_nome 
                FROM internacoes i 
                JOIN usuarios u ON i.medico_id = u.id 
                WHERE i.paciente_id = :paciente_id 
                ORDER BY i.data_internacao DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['paciente_id' => $paciente_id]);
        return $stmt->fetchAll();
    }
}
?>