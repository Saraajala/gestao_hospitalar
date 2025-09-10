<?php
require_once '../../config.php';

// Verificar se está logado e é médico
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'medico') {
    header('Location: ../login.php');
    exit();
}

require_once '../../controller/MedicoController.php';
require_once '../../model/MedicoModel.php';

$medicoModel = new MedicoModel($pdo);
$controller = new MedicoController($pdo);

// Processar limpeza automática de leitos (executar a cada acesso)
$medicoModel->processarLimpezaLeitos();

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['internar'])) {
        $mensagem = $controller->internarPaciente();
    } elseif (isset($_POST['dar_alta'])) {
        $mensagem = $controller->darAlta();
    }
}

$pacientesRisco = $medicoModel->listarPacientesRisco();
$internacoes = $medicoModel->listarInternacoes();

// Buscar alas e leitos disponíveis
$alas = ['Ala A', 'Ala B', 'Ala C', 'Ala D', 'UTI', 'Pediatria', 'Cirurgia'];
$leitos_por_ala = [
    'Ala A' => ['101', '102', '103', '104'],
    'Ala B' => ['201', '202', '203', '204'],
    'Ala C' => ['301', '302', '303', '304'],
    'Ala D' => ['401', '402', '403', '404'],
    'UTI' => ['UTI-1', 'UTI-2', 'UTI-3', 'UTI-4'],
    'Pediatria' => ['P-1', 'P-2', 'P-3', 'P-4'],
    'Cirurgia' => ['C-1', 'C-2', 'C-3', 'C-4']
];

// Buscar leitos ocupados
$leitos_ocupados = $medicoModel->listarLeitosOcupados();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Internações - Gestão Hospitalar</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .limpeza { background-color: #ffe6e6; }
    </style>
</head>
<body>
    <h1>Gestão Hospitalar</h1>
    
    <div>
        <span>Olá, Dr. <?php echo $_SESSION['usuario_nome']; ?></span> | 
        <a href="home.php">Início</a> | 
        <a href="../../logout.php">Sair</a>
    </div>
    
    <div>
        <a href="home.php">Início</a> |
        <a href="exames.php">Exames</a> |
        <a href="consultas.php">Consultas</a> |
        <a href="internacoes.php">Internações</a> |
        <a href="notificacoes.php">Notificações</a>
    </div>
    
    <h2>Internar Paciente</h2>
    
    <?php if ($mensagem): ?>
        <div><?php echo $mensagem; ?></div>
    <?php endif; ?>
    
    <form method="post">
        <input type="hidden" name="internar" value="1">
        
        <div>
            <label>Paciente em Risco:</label>
            <select name="paciente_id" required>
                <option value="">Selecione o paciente</option>
                <?php foreach ($pacientesRisco as $paciente): ?>
                    <option value="<?php echo $paciente['id']; ?>">
                        <?php echo $paciente['nome']; ?> (Risco)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div>
            <label>Ala:</label>
            <select name="ala" id="ala" required onchange="atualizarLeitos()">
                <option value="">Selecione a ala</option>
                <?php foreach ($alas as $ala): ?>
                    <option value="<?php echo $ala; ?>"><?php echo $ala; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div>
            <label>Leito:</label>
            <select name="leito" id="leito" required>
                <option value="">Primeiro selecione a ala</option>
            </select>
        </div>
        
        <div>
            <label>Estado do Paciente:</label>
            <select name="estado_paciente" required>
                <option value="estavel">Estável</option>
                <option value="critico">Crítico</option>
                <option value="grave">Grave</option>
                <option value="observacao">Em observação</option>
            </select>
        </div>
        
        <div>
            <button type="submit">Internar Paciente</button>
        </div>
    </form>
    
    <h2>Pacientes Internados</h2>
    
    <table>
        <tr>
            <th>Paciente</th>
            <th>Médico</th>
            <th>Ala</th>
            <th>Leito</th>
            <th>Estado</th>
            <th>Data Internação</th>
            <th>Status Leito</th>
            <th>Ações</th>
        </tr>
        
        <?php foreach ($internacoes as $internacao): 
            $status_leito = '';
            $classe_linha = '';
            
            // Verificar status do leito
            if ($internacao['data_alta'] !== null) {
                $tempo_alta = time() - strtotime($internacao['data_alta']);
                if ($tempo_alta < 10) { // 10 segundos para limpeza
                    $status_leito = 'Em limpeza';
                    $classe_linha = 'limpeza';
                } else {
                    $status_leito = 'Livre';
                }
            } else {
                $status_leito = 'Ocupado';
            }
        ?>
        <tr class="<?php echo $classe_linha; ?>">
            <td><?php echo $internacao['paciente_nome']; ?></td>
            <td><?php echo $internacao['medico_nome']; ?></td>
            <td><?php echo $internacao['ala']; ?></td>
            <td><?php echo $internacao['leito']; ?></td>
            <td><?php echo $internacao['estado_paciente']; ?></td>
            <td><?php echo $internacao['data_internacao']; ?></td>
            <td><?php echo $status_leito; ?></td>
            <td>
                <?php if ($internacao['data_alta'] === null): ?>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="dar_alta" value="1">
                    <input type="hidden" name="internacao_id" value="<?php echo $internacao['id']; ?>">
                    <button type="submit">Dar Alta</button>
                </form>
                <?php else: ?>
                <span>Alta dada</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <script>
    function atualizarLeitos() {
        const alaSelect = document.getElementById('ala');
        const leitoSelect = document.getElementById('leito');
        const alaSelecionada = alaSelect.value;
        
        // Limpar select de leitos
        leitoSelect.innerHTML = '<option value="">Selecione o leito</option>';
        
        if (alaSelecionada) {
            const leitos = <?php echo json_encode($leitos_por_ala); ?>;
            const leitosOcupados = <?php echo json_encode($leitos_ocupados); ?>;
            
            if (leitos[alaSelecionada]) {
                leitos[alaSelecionada].forEach(leito => {
                    // Verificar se o leito está ocupado
                    const leitoOcupado = leitosOcupados.some(ocupado => 
                        ocupado.ala === alaSelecionada && ocupado.leito === leito
                    );
                    
                    if (!leitoOcupado) {
                        const option = document.createElement('option');
                        option.value = leito;
                        option.textContent = leito;
                        leitoSelect.appendChild(option);
                    }
                });
            }
        }
    }
    
    // Atualizar leitos a cada 5 segundos (simulação tempo real)
    setInterval(() => {
        location.reload();
    }, 5000);
    </script>
</body>
</html>