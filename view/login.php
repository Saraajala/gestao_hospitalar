<?php
require_once '../config.php';

if (isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php');
    exit();
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once '../controller/UsuarioController.php';
    $controller = new UsuarioController($pdo);
    $erro = $controller->login();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    
    <?php if ($erro) echo "<p>$erro</p>"; ?>
    
    <form method="post">
        <div>
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <div>
            <label>Senha:</label>
            <input type="password" name="senha" required>
        </div>
        <div>
            <button type="submit">Entrar</button>
        </div>
    </form>
    
    <p><a href="registro.php">Cadastrar</a> | <a href="recuperar_senha.php">Esqueci a senha</a></p>
</body>
</html>