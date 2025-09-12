<?php
class UsuarioModel
{
    private $pdo;
    private $table = "usuarios";

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function verificarEmail($email)
    {
        $sql = "SELECT id FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public function criarUsuario($dados)
    {
        // Primeiro, criar o usuário na tabela usuarios (sem area_atuacao)
        $sql = "INSERT INTO " . $this->table . " 
                 (nome, email, telefone, sexo, senha, tipo) 
                 VALUES (:nome, :email, :telefone, :sexo, :senha, :tipo)";

        $stmt = $this->pdo->prepare($sql);

        $senha_hash = password_hash($dados['senha'], PASSWORD_DEFAULT);

        $sucesso = $stmt->execute([
            'nome' => $dados['nome'],
            'email' => $dados['email'],
            'telefone' => $dados['telefone'],
            'sexo' => $dados['sexo'],
            'senha' => $senha_hash,
            'tipo' => $dados['tipo']
        ]);

        // Se for médico, criar registro na tabela medicos
        if ($sucesso && $dados['tipo'] == 'medico' && isset($dados['area_atuacao'])) {
            $usuario_id = $this->pdo->lastInsertId();
            return $this->criarMedico($usuario_id, $dados['area_atuacao']);
        }

        return $sucesso;
    }

    private function criarMedico($usuario_id, $area_atuacao)
    {
        $sql = "INSERT INTO medicos (usuario_id, area_atuacao_id) 
                VALUES (:usuario_id, :area_atuacao_id)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'usuario_id' => $usuario_id,
            'area_atuacao_id' => $area_atuacao
        ]);
    }

    public function verificarLogin($email, $senha)
    {
        $sql = "SELECT id, nome, senha, tipo FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);

        $usuario = $stmt->fetch();

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            return $usuario;
        }
        return false;
    }

    public function atualizarUsuario($id, $dados)
    {
        $sql = "UPDATE " . $this->table . " 
                 SET nome = :nome, email = :email, telefone = :telefone, 
                 sexo = :sexo WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'nome' => $dados['nome'],
            'email' => $dados['email'],
            'telefone' => $dados['telefone'],
            'sexo' => $dados['sexo']
        ]);
    }

    public function atualizarSenha($email, $nova_senha)
    {
        $sql = "UPDATE " . $this->table . " SET senha = :senha WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);

        $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);

        return $stmt->execute([
            'email' => $email,
            'senha' => $senha_hash
        ]);
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT u.*, m.area_atuacao_id 
                FROM " . $this->table . " u 
                LEFT JOIN medicos m ON u.id = m.usuario_id 
                WHERE u.id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function listarPacientes()
    {
        $sql = "SELECT id, nome FROM " . $this->table . " WHERE tipo = 'paciente'";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function listarMedicos()
    {
        $sql = "SELECT u.id, u.nome, a.nome as area_atuacao 
                FROM " . $this->table . " u 
                JOIN medicos m ON u.id = m.usuario_id 
                JOIN areas_atuacao a ON m.area_atuacao_id = a.id 
                WHERE u.tipo = 'medico'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function buscarAreaAtuacaoMedico($medico_id)
    {
        $sql = "SELECT area_atuacao_id FROM medicos WHERE usuario_id = :medico_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['medico_id' => $medico_id]);
        $result = $stmt->fetch();
        return $result ? $result['area_atuacao_id'] : null;
    }

    public function atualizarMedico($usuario_id, $area_atuacao_id)
    {
        $sql = "UPDATE medicos SET area_atuacao_id = :area_atuacao_id WHERE usuario_id = :usuario_id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'usuario_id' => $usuario_id,
            'area_atuacao_id' => $area_atuacao_id
        ]);
    }

public function listarPorTipo($tipo) {
    try {
        $sql = "SELECT id, nome, email FROM usuarios WHERE tipo = :tipo AND ativo = 1 ORDER BY nome";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':tipo', $tipo);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Erro ao listar usuários por tipo: " . $e->getMessage());
        return [];
    }
}
}
?>