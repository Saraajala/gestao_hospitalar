<?php
require_once '../../config.php';

// Verificar se está logado e é médico
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'medico') {
    header('Location: ../login.php');
    exit();
}

require_once '../../model/UsuarioModel.php';
require_once '../../model/MedicoModel.php';

$usuarioModel = new UsuarioModel($pdo);
$medicoModel = new MedicoModel($pdo);

// Buscar informações do usuário
$usuario = $usuarioModel->buscarPorId($_SESSION['usuario_id']);

// Buscar áreas de atuação
$areas_atuacao = [];
try {
    $sql = "SELECT id, nome FROM areas_atuacao";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $areas_atuacao = $stmt->fetchAll();
} catch (Exception $e) {
    $areas_atuacao = [];
}

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Atualizar dados básicos do usuário
    $dados_usuario = [
        'nome' => $_POST['nome'],
        'email' => $_POST['email'],
        'telefone' => $_POST['telefone'],
        'sexo' => $_POST['sexo']
    ];

    if ($usuarioModel->atualizarUsuario($_SESSION['usuario_id'], $dados_usuario)) {
        // Atualizar área de atuação do médico
        if (isset($_POST['area_atuacao_id'])) {
            $medicoModel->atualizarAreaAtuacao($_SESSION['usuario_id'], $_POST['area_atuacao_id']);
        }
        
        $mensagem = "Perfil atualizado com sucesso!";
        $usuario = $usuarioModel->buscarPorId($_SESSION['usuario_id']);
        $_SESSION['usuario_nome'] = $usuario['nome'];
    } else {
        $mensagem = "Erro ao atualizar perfil.";
    }
}

// Buscar área de atuação atual do médico
$area_atuacao_atual = $medicoModel->buscarAreaAtuacaoMedico($_SESSION['usuario_id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Perfil - Gestão Hospitalar</title>
</head>
<body>
    <div class="header">
        <h1>Gestão Hospitalar</h1>
        <div>
            <span>Olá, Dr. <?php echo $_SESSION['usuario_nome']; ?></span> | 
            <a href="home.php">Início</a> | 
            <a href="../../logout.php">Sair</a>
        </div>
    </div>
    
    <div class="menu">
        <a href="home.php">Início</a> |
        <a href="exames.php">Exames</a> |
        <a href="consultas.php">Consultas</a> |
        <a href="internacoes.php">Internações</a> |
        <a href="notificacoes.php">Notificações</a> |
        <a href="perfil.php">Perfil</a>
    </div>
    
    <h2>Meu Perfil</h2>
    
    <?php if ($mensagem): ?>
        <div class="<?php echo strpos($mensagem, 'sucesso') !== false ? 'success' : 'error'; ?>">
            <?php echo $mensagem; ?>
        </div>
    <?php endif; ?>
    
    <form method="post">
        <div class="form-group">
            <label>Nome:</label>
            <input type="text" name="nome" value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Telefone:</label>
            <input type="text" name="telefone" value="<?php echo htmlspecialchars($usuario['telefone']); ?>">
        </div>
        
        <div class="form-group">
            <label>Sexo:</label>
            <select name="sexo" required>
                <option value="M" <?php echo $usuario['sexo'] == 'M' ? 'selected' : ''; ?>>Masculino</option>
                <option value="F" <?php echo $usuario['sexo'] == 'F' ? 'selected' : ''; ?>>Feminino</option>
                <option value="O" <?php echo $usuario['sexo'] == 'O' ? 'selected' : ''; ?>>Outro</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Área de Atuação:</label>
            <select name="area_atuacao_id" required>
                <option value="">Selecione uma área</option>
                <?php foreach ($areas_atuacao as $area): ?>
                    <option value="<?php echo $area['id']; ?>" 
                        <?php echo $area_atuacao_atual == $area['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($area['nome']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Tipo de Usuário:</label>
            <input type="text" value="Médico" disabled>
        </div>
        
        <div>
            <button type="submit">Atualizar Perfil</button>
            <a href="home.php" style="margin-left: 10px;">Cancelar</a>
        </div>
    </form>
    
    <div>
        <h3>Alterar Senha</h3>
        <p>Para alterar sua senha, entre em contato com o administrador do sistema.</p>
        <p>Ou acesse: <a href="../../recuperar_senha.php">Recuperar Senha</a></p>
    </div>
</body>
</html>