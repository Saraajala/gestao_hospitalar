<?php
require_once '../../config.php';

// Verificar se está logado e é médico
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'medico') {
    header('Location: ../login.php');
    exit();
}

// Buscar informações do usuário
require_once '../../model/UsuarioModel.php';
$usuarioModel = new UsuarioModel($pdo);
$usuario = $usuarioModel->buscarPorId($_SESSION['usuario_id']);

// Buscar área de atuação do médico
require_once '../../model/MedicoModel.php';
$medicoModel = new MedicoModel($pdo);
$area_atuacao_id = $medicoModel->buscarAreaAtuacaoMedico($_SESSION['usuario_id']);

// Buscar nome da área de atuação
$area_atuacao_nome = 'Não definida';
if ($area_atuacao_id) {
    try {
        $sql = "SELECT nome FROM areas_atuacao WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $area_atuacao_id]);
        $area = $stmt->fetch();
        if ($area) {
            $area_atuacao_nome = $area['nome'];
        }
    } catch (Exception $e) {
        // Ignora erro se a tabela não existir
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Médico - Gestão Hospitalar</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .menu { background: #f8f9fa; padding: 15px; margin-bottom: 20px; }
        .menu a { margin-right: 15px; text-decoration: none; color: #007bff; }
        .menu a:hover { text-decoration: underline; }
        .welcome { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Gestão Hospitalar</h1>
        <div>
            <span>Olá, Dr. <?php echo $_SESSION['usuario_nome']; ?></span> | 
            <a href="perfil.php">Perfil</a> | 
            <a href="../../logout.php">Sair</a>
        </div>
    </div>
    
<div>
    <a href="home.php">Início</a> |
    <a href="exames.php">Exames</a> |
    <a href="consultas.php">Consultas</a> |
    <a href="agendar_consulta.php">Agendar Consulta</a> | <!-- LINK ADICIONADO -->
    <a href="internacoes.php">Internações</a> |
    <a href="notificacoes.php">Notificações</a>
</div>
    
    <div class="welcome">
        <h2>Bem-vindo, Dr. <?php echo $_SESSION['usuario_nome']; ?></h2>
        <p>Área de atuação: <?php echo $area_atuacao_nome; ?></p>
    </div>
    
    <div>
        <h3>Resumo</h3>
        <p>Esta é a área do médico. Aqui você pode:</p>
        <ul>
            <li>Agendar exames para pacientes</li>
            <li>Visualizar e gerenciar consultas</li>
        </ul>
    </div>
</body>
</html>