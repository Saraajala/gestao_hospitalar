<?php
require_once '../config.php';

if (isset($_SESSION['usuario_id'])) {
    header('Location: ../index.php');
    exit();
}

// Buscar áreas de atuação
$areas_atuacao = [];
try {
    $sql = "SELECT id, nome FROM areas_atuacao";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $areas_atuacao = $stmt->fetchAll();
} catch (Exception $e) {
    // Se der erro, usar áreas padrão
    $areas_atuacao = [
        ['id' => 1, 'nome' => 'Cardiologia'],
        ['id' => 2, 'nome' => 'Dermatologia'],
        ['id' => 3, 'nome' => 'Pediatria']
    ];
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once '../controller/UsuarioController.php';
    $controller = new UsuarioController($pdo);
    $erro = $controller->registrar();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
</head>
<body>
    <h2>Cadastro</h2>
    
    <?php if ($erro) echo "<p>$erro</p>"; ?>
    
    <form method="post">
        <div>
            <label>Nome:</label>
            <input type="text" name="nome" required>
        </div>
        <div>
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <div>
            <label>Telefone:</label>
            <input type="text" name="telefone">
        </div>
        <div>
            <label>Sexo:</label>
            <select name="sexo" required>
                <option value="M">Masculino</option>
                <option value="F">Feminino</option>
                <option value="O">Outro</option>
            </select>
        </div>
        <div>
            <label>Senha:</label>
            <input type="password" name="senha" required>
        </div>
        <div>
            <label>Tipo de usuário:</label>
            <select name="tipo" id="tipo" required onchange="toggleAreaAtuacao()">
                <option value="paciente">Paciente</option>
                <option value="medico">Médico</option>
            </select>
        </div>
        <div id="area_atuacao_div" style="display:none">
            <label>Área de atuação:</label>
            <select name="area_atuacao">
                <?php foreach ($areas_atuacao as $area): ?>
                    <option value="<?php echo $area['id']; ?>"><?php echo $area['nome']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <button type="submit">Cadastrar</button>
        </div>
    </form>
    
    <p><a href="login.php">Login</a></p>

    <script>
        function toggleAreaAtuacao() {
            var tipo = document.getElementById('tipo').value;
            var areaDiv = document.getElementById('area_atuacao_div');
            areaDiv.style.display = (tipo == 'medico') ? 'block' : 'none';
        }
        window.onload = toggleAreaAtuacao;
    </script>
</body>
</html>