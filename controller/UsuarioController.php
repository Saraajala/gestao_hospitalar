<?php
require_once '../model/UsuarioModel.php';

class UsuarioController {
    private $model;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->model = new UsuarioModel($pdo);
    }

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $dados = [
                'nome' => $_POST['nome'],
                'email' => $_POST['email'],
                'telefone' => $_POST['telefone'],
                'sexo' => $_POST['sexo'],
                'senha' => $_POST['senha'],
                'tipo' => $_POST['tipo'],
                'area_atuacao' => isset($_POST['area_atuacao']) ? $_POST['area_atuacao'] : null
            ];

            if ($this->model->verificarEmail($dados['email'])) {
                return "Email já cadastrado.";
            }

            if ($this->model->criarUsuario($dados)) {
                $usuario = $this->model->verificarLogin($dados['email'], $dados['senha']);
                if ($usuario) {
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_tipo'] = $usuario['tipo'];
                    $_SESSION['usuario_nome'] = $usuario['nome'];
                    header('Location: ../index.php');
                    exit();
                }
            }
            return "Erro ao cadastrar.";
        }
        return null;
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'];
            $senha = $_POST['senha'];

            $usuario = $this->model->verificarLogin($email, $senha);
            if ($usuario) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_tipo'] = $usuario['tipo'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                header('Location: ../index.php');
                exit();
            }
            return "Email ou senha incorretos.";
        }
        return null;
    }

    public function recuperarSenha() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'];
            $nova_senha = $_POST['nova_senha'];

            if ($this->model->verificarEmail($email)) {
                if ($this->model->atualizarSenha($email, $nova_senha)) {
                    return "Senha alterada com sucesso.";
                }
                return "Erro ao alterar senha.";
            }
            return "Email não encontrado.";
        }
        return null;
    }
}
?>