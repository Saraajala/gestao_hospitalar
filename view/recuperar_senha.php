<?php
require_once '../config.php';

if (isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php');
    exit();
}

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once '../controller/UsuarioController.php';
    $controller = new UsuarioController($pdo);
    $resultado = $controller->recuperarSenha();
    
    if (strpos($resultado, 'sucesso') !== false) {
        $sucesso = $resultado;
    } else {
        $erro = $resultado;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Recuperar Senha</title>
</head>
<body>
    <h2>Recuperar Senha</h2>
    
    <?php if ($erro) echo "<p>$erro</p>"; ?>
    <?php if ($sucesso) echo "<p>$sucesso</p>"; ?>
    
    <?php if (!$sucesso): ?>
    <form method="post">
        <div>
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <div>
            <label>Nova Senha:</label>
            <input type="password" name="nova_senha" required>
        </div>
        <div>
            <button type="submit">Alterar Senha</button>
        </div>
    </form>
    <?php endif; ?>
    
    <p><a href="login.php">Voltar para Login</a></p>
</body>
</html>