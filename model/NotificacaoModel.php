<?php
class NotificacaoModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function criarNotificacao($usuario_id, $mensagem, $tipo, $urgente = false) {
        $sql = "INSERT INTO notificacoes (usuario_id, mensagem, tipo, urgente) 
                VALUES (:usuario_id, :mensagem, :tipo, :urgente)";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'usuario_id' => $usuario_id,
            'mensagem' => $mensagem,
            'tipo' => $tipo,
            'urgente' => $urgente
        ]);
    }

    public function buscarNotificacoesMedico($medico_id, $tipo = null) {
        $sql = "SELECT n.* FROM notificacoes n 
                INNER JOIN usuarios u ON n.usuario_id = u.id 
                WHERE u.id = :medico_id";
        
        if ($tipo) {
            $sql .= " AND n.tipo = :tipo";
        }
        
        $sql .= " ORDER BY n.created_at DESC LIMIT 10";
        
        $stmt = $this->pdo->prepare($sql);
        
        $params = ['medico_id' => $medico_id];
        if ($tipo) {
            $params['tipo'] = $tipo;
        }
        
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function marcarComoLida($notificacao_id) {
        $sql = "UPDATE notificacoes SET lida = 1 WHERE id = :notificacao_id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['notificacao_id' => $notificacao_id]);
    }

    public function contarNotificacoesNaoLidas($usuario_id) {
        $sql = "SELECT COUNT(*) as total FROM notificacoes 
                WHERE usuario_id = :usuario_id AND lida = 0";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['usuario_id' => $usuario_id]);
        $result = $stmt->fetch();
        return $result['total'];
    }
}
?>