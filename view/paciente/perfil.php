<?php
require_once '../../config.php';

// Verificar se está logado e é paciente
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'paciente') {
    header('Location: ../login.php');
    exit();
}

require_once '../../model/UsuarioModel.php';

$usuarioModel = new UsuarioModel($pdo);
$usuario = $usuarioModel->buscarPorId($_SESSION['usuario_id']);

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dados = [
        'nome' => $_POST['nome'],
        'email' => $_POST['email'],
        'telefone' => $_POST['telefone'],
        'sexo' => $_POST['sexo']
    ];

    if ($usuarioModel->atualizarUsuario($_SESSION['usuario_id'], $dados)) {
        $mensagem = "Perfil atualizado com sucesso!";
        $usuario = $usuarioModel->buscarPorId($_SESSION['usuario_id']);
        $_SESSION['usuario_nome'] = $usuario['nome'];
    } else {
        $mensagem = "Erro ao atualizar perfil.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Perfil - Gestão Hospitalar</title>
</head>
<body>
    <h1>Gestão Hospitalar</h1>
    
    <div>
        <span>Olá, <?php echo $_SESSION['usuario_nome']; ?></span> | 
        <a href="home.php">Início</a> | 
        <a href="../../logout.php">Sair</a>
    </div>
    
    <div>
        <a href="home.php">Início</a> |
        <a href="consultas.php">Consultas</a> |
        <a href="historico.php">Histórico</a>
    </div>
    
    <h2>Meu Perfil</h2>
    
    <?php if ($mensagem): ?>
        <div><?php echo $mensagem; ?></div>
    <?php endif; ?>
    
    <form method="post">
        <div>
            <label>Nome:</label>
            <input type="text" name="nome" value="<?php echo $usuario['nome']; ?>" required>
        </div>
        
        <div>
            <label>Email:</label>
            <input type="email" name="email" value="<?php echo $usuario['email']; ?>" required>
        </div>
        
        <div>
            <label>Telefone:</label>
            <input type="text" name="telefone" value="<?php echo $usuario['telefone']; ?>">
        </div>
        
        <div>
            <label>Sexo:</label>
            <select name="sexo" required>
                <option value="M" <?php echo $usuario['sexo'] == 'M' ? 'selected' : ''; ?>>Masculino</option>
                <option value="F" <?php echo $usuario['sexo'] == 'F' ? 'selected' : ''; ?>>Feminino</option>
                <option value="O" <?php echo $usuario['sexo'] == 'O' ? 'selected' : ''; ?>>Outro</option>
            </select>
        </div>
        
        <div>
            <button type="submit">Atualizar Perfil</button>
        </div>
    </form>
</body>
</html>