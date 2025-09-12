<?php
class DiagnosticoModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listarPorArea($area_atuacao_id) {
        $sql = "SELECT * FROM diagnosticos WHERE area_atuacao_id = :area_id ORDER BY codigo";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['area_id' => $area_atuacao_id]);
        return $stmt->fetchAll();
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM diagnosticos WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function listarTodos() {
        $sql = "SELECT d.*, a.nome as area_nome 
                FROM diagnosticos d 
                JOIN area_atuacao a ON d.area_atuacao_id = a.id 
                ORDER BY a.nome, d.codigo";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }
}
?>