<?php
class NotificacaoModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listarPorUsuario($usuario_id) {
        $sql = "SELECT * FROM notificacoes WHERE usuario_id = :usuario_id 
                ORDER BY data_notificacao DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['usuario_id' => $usuario_id]);
        return $stmt->fetchAll();
    }

    public function marcarComoLida($notificacao_id) {
        $sql = "UPDATE notificacoes SET lida = 'sim' WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $notificacao_id]);
    }

    public function criarNotificacao($usuario_id, $mensagem, $tipo = 'geral', $chave_unica = null) {
        $data_notificacao = date('Y-m-d H:i:s');
        
        $sql = "INSERT INTO notificacoes (usuario_id, mensagem, data_notificacao, tipo, lida, chave_unica) 
                VALUES (:usuario_id, :mensagem, :data_notificacao, :tipo, 'nao', :chave_unica)";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'usuario_id' => $usuario_id,
            'mensagem' => $mensagem,
            'data_notificacao' => $data_notificacao,
            'tipo' => $tipo,
            'chave_unica' => $chave_unica
        ]);
    }

    public function getNaoLidas($usuario_id) {
        $sql = "SELECT COUNT(*) as total FROM notificacoes 
                WHERE usuario_id = :usuario_id AND lida = 'nao'";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['usuario_id' => $usuario_id]);
        $result = $stmt->fetch();
        return $result['total'];
    }

    public function verificarNotificacaoExistente($usuario_id, $chave_unica) {
        $sql = "SELECT COUNT(*) as total FROM notificacoes 
                WHERE usuario_id = :usuario_id AND chave_unica = :chave_unica";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'usuario_id' => $usuario_id,
            'chave_unica' => $chave_unica
        ]);
        $result = $stmt->fetch();
        return $result['total'] > 0;
    }

    public function limparNotificacoesAntigas($usuario_id, $dias = 30) {
        $data_limite = date('Y-m-d H:i:s', strtotime("-$dias days"));
        
        $sql = "DELETE FROM notificacoes 
                WHERE usuario_id = :usuario_id AND data_notificacao < :data_limite";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'usuario_id' => $usuario_id,
            'data_limite' => $data_limite
        ]);
    }
}
?>