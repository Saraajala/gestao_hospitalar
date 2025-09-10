<?php
class MedicoModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listarPacientes() {
        $sql = "SELECT id, nome FROM usuarios WHERE tipo = 'paciente'";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function listarTiposExame() {
        $sql = "SELECT id, nome FROM tipos_exame";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function listarTiposExamePorArea($area_atuacao_id) {
        $sql = "SELECT id, nome FROM tipos_exame WHERE area_atuacao_id = :area_atuacao_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['area_atuacao_id' => $area_atuacao_id]);
        return $stmt->fetchAll();
    }

    public function buscarExame($exame_id) {
        $sql = "SELECT e.*, u.nome as paciente_nome, t.nome as tipo_exame 
                FROM exames e 
                JOIN usuarios u ON e.paciente_id = u.id 
                JOIN tipos_exame t ON e.tipo_exame_id = t.id 
                WHERE e.id = :exame_id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['exame_id' => $exame_id]);
        return $stmt->fetch();
    }

    public function atualizarExame($exame_id, $dados) {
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

    public function agendarConsulta($dados) {
        $sql = "INSERT INTO consultas (paciente_id, medico_id, data_agendamento, motivo) 
                VALUES (:paciente_id, :medico_id, :data_agendamento, :motivo)";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'paciente_id' => $dados['paciente_id'],
            'medico_id' => $dados['medico_id'],
            'data_agendamento' => $dados['data_agendamento'],
            'motivo' => $dados['motivo']
        ]);
    }

    public function listarConsultas($medico_id) {
        $sql = "SELECT c.*, u.nome as paciente_nome 
                FROM consultas c 
                JOIN usuarios u ON c.paciente_id = u.id 
                WHERE c.medico_id = :medico_id 
                ORDER BY c.data_agendamento DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['medico_id' => $medico_id]);
        return $stmt->fetchAll();
    }

    public function listarPacientesRisco() {
        $sql = "SELECT u.* 
                FROM usuarios u 
                JOIN exames e ON u.id = e.paciente_id 
                WHERE e.estado_paciente = 'risco' 
                GROUP BY u.id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function internarPaciente($dados) {
        $sql = "INSERT INTO internacoes (paciente_id, medico_id, ala, leito, estado_paciente) 
                VALUES (:paciente_id, :medico_id, :ala, :leito, :estado_paciente)";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'paciente_id' => $dados['paciente_id'],
            'medico_id' => $dados['medico_id'],
            'ala' => $dados['ala'],
            'leito' => $dados['leito'],
            'estado_paciente' => $dados['estado_paciente']
        ]);
    }

    public function listarInternacoes() {
        $sql = "SELECT i.*, u.nome as paciente_nome, m.nome as medico_nome 
                FROM internacoes i 
                JOIN usuarios u ON i.paciente_id = u.id 
                JOIN usuarios m ON i.medico_id = m.id 
                WHERE i.data_alta IS NULL 
                ORDER BY i.data_internacao DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function darAlta($internacao_id) {
        $sql = "UPDATE internacoes SET data_alta = NOW() WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $internacao_id]);
    }

    public function adicionarNotificacao($dados) {
        $sql = "INSERT INTO notificacoes (usuario_id, mensagem, data_notificacao) 
                VALUES (:usuario_id, :mensagem, :data_notificacao)";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'usuario_id' => $dados['usuario_id'],
            'mensagem' => $dados['mensagem'],
            'data_notificacao' => $dados['data_notificacao']
        ]);
    }

    public function listarNotificacoes($usuario_id) {
        $sql = "SELECT * FROM notificacoes WHERE usuario_id = :usuario_id ORDER BY data_notificacao DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['usuario_id' => $usuario_id]);
        return $stmt->fetchAll();
    }

    public function buscarAreaAtuacaoMedico($medico_id) {
        $sql = "SELECT area_atuacao_id FROM medicos WHERE usuario_id = :medico_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['medico_id' => $medico_id]);
        $result = $stmt->fetch();
        return $result ? $result['area_atuacao_id'] : null;
    }

    public function criarNotificacaoPaciente($paciente_id, $mensagem, $tipo = 'consulta') {
        $data_notificacao = date('Y-m-d H:i:s');
        
        $sql = "INSERT INTO notificacoes (usuario_id, mensagem, data_notificacao, tipo, lida) 
                VALUES (:usuario_id, :mensagem, :data_notificacao, :tipo, 'nao')";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'usuario_id' => $paciente_id,
            'mensagem' => $mensagem,
            'data_notificacao' => $data_notificacao,
            'tipo' => $tipo
        ]);
    }

    public function buscarTipoExame($tipo_exame_id) {
        $sql = "SELECT nome FROM tipos_exame WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $tipo_exame_id]);
        $result = $stmt->fetch();
        return $result ? $result['nome'] : 'Exame';
    }
     public function buscarAreaAtuacao($usuario_id) {
        $sql = "SELECT a.nome as area_atuacao 
                FROM medicos m 
                JOIN areas_atuacao a ON m.area_atuacao_id = a.id 
                WHERE m.usuario_id = :usuario_id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['usuario_id' => $usuario_id]);
        $result = $stmt->fetch();
        
        return $result ? $result['area_atuacao'] : 'Não definida';
    }

    public function atualizarAreaAtuacao($usuario_id, $area_atuacao_id) {
        // Verificar se já é médico
        $sql_check = "SELECT COUNT(*) as total FROM medicos WHERE usuario_id = :usuario_id";
        $stmt_check = $this->pdo->prepare($sql_check);
        $stmt_check->execute(['usuario_id' => $usuario_id]);
        $result = $stmt_check->fetch();

        if ($result['total'] > 0) {
            // Atualizar
            $sql = "UPDATE medicos SET area_atuacao_id = :area_atuacao_id 
                    WHERE usuario_id = :usuario_id";
        } else {
            // Inserir
            $sql = "INSERT INTO medicos (usuario_id, area_atuacao_id) 
                    VALUES (:usuario_id, :area_atuacao_id)";
        }

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'usuario_id' => $usuario_id,
            'area_atuacao_id' => $area_atuacao_id
        ]);
    }

    public function isMedico($usuario_id) {
        $sql = "SELECT COUNT(*) as total FROM medicos WHERE usuario_id = :usuario_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['usuario_id' => $usuario_id]);
        $result = $stmt->fetch();
        
        return $result['total'] > 0;
    }

    public function agendarExame($dados) {
        $sql = "INSERT INTO exames (paciente_id, medico_id, tipo_exame_id, data_agendamento) 
                VALUES (:paciente_id, :medico_id, :tipo_exame_id, :data_agendamento)";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'paciente_id' => $dados['paciente_id'],
            'medico_id' => $dados['medico_id'],
            'tipo_exame_id' => $dados['tipo_exame_id'],
            'data_agendamento' => $dados['data_agendamento']
        ]);
    }

    public function listarExames($medico_id) {
        $sql = "SELECT e.*, u.nome as paciente_nome, t.nome as tipo_exame 
                FROM exames e 
                JOIN usuarios u ON e.paciente_id = u.id 
                JOIN tipos_exame t ON e.tipo_exame_id = t.id 
                WHERE e.medico_id = :medico_id 
                ORDER BY e.data_agendamento DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['medico_id' => $medico_id]);
        return $stmt->fetchAll();
    }

    public function listarLeitosOcupados() {
    $sql = "SELECT ala, leito FROM internacoes WHERE data_alta IS NULL";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

public function processarLimpezaLeitos() {
    // Buscar leitos que receberam alta há mais de 10 segundos
    $sql = "SELECT id, ala, leito, data_alta 
            FROM internacoes 
            WHERE data_alta IS NOT NULL 
            AND TIMESTAMPDIFF(SECOND, data_alta, NOW()) >= 10";
    
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute();
    $leitos_limpos = $stmt->fetchAll();
    
    // Podemos registrar a limpeza ou fazer outras ações aqui
    foreach ($leitos_limpos as $leito) {
        // Exemplo: registrar limpeza em log ou outra tabela
        error_log("Leito " . $leito['ala'] . "-" . $leito['leito'] . " limpo e liberado");
    }
    
    return count($leitos_limpos);
}

}
?>