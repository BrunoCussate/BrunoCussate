<?php
include 'conexao.php';
session_start();

// Recupera o ID do usuário da sessão
$iduser = $_SESSION['iduser'] ?? null;

if (!$iduser) {
    echo "<script>
            alert('Usuário não autenticado. Faça login novamente.');
            window.location.href = 'index.html';
          </script>";
    exit;
}

// Recebe as respostas do formulário
$respostas = [];
for ($i = 1; $i <= 19; $i++) {
    $respostas[] = $_POST["q$i"] ?? null;
}

// Inicializa os contadores
$contadores = [
    'capoeira' => 0,
    'muaythai' => 0,
    'jiujitsu' => 0
];

// Conta as respostas
foreach ($respostas as $resposta) {
    if (isset($contadores[$resposta])) {
        $contadores[$resposta]++;
    }
}

// Total de perguntas
$total_perguntas = count($respostas);

// Calcula as porcentagens
$percentuais = [];
foreach ($contadores as $modalidade => $contagem) {
    $percentuais[$modalidade] = ($contagem / $total_perguntas) * 100;
}

// Determina o estilo vencedor
arsort($contadores);
$resultado = array_key_first($contadores);

// Verifica empate
if (count(array_unique($contadores)) === 1) {
    $resultado = 'Empate';
}

// Inserção na tabela RESPOSTAS
$sql = "INSERT INTO RESPOSTAS (IDUSER, MODALIDADES) VALUES ('$iduser', '$resultado')";
if ($conn->query($sql) !== TRUE) {
    echo "Erro ao registrar a modalidade: " . $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do Quiz</title>
    <link rel="stylesheet" href="resultado.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header></header>

    <!-- Botão de voltar -->
    <a href="index.html" class="back-button" title="Voltar para a página inicial">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
        </svg>
    </a>

    <main class="container">
        <div class="result-container">
            <h2>Resultado Final</h2>
            <p>Com base em suas respostas, aqui está o seu resultado:</p>
            <ul>
                <li><b>Capoeira:</b> <?php echo number_format($percentuais['capoeira'], 2); ?>%</li>
                <li><b>Muay Thai:</b> <?php echo number_format($percentuais['muaythai'], 2); ?>%</li>
                <li><b>Jiu-Jitsu:</b> <?php echo number_format($percentuais['jiujitsu'], 2); ?>%</li>
            </ul>
            <p>Seu estilo de luta mais alinhado é: <strong><?php echo $resultado; ?></strong></p>

            <!-- Canvas para o gráfico -->
            <canvas id="resultChart" width="400" height="200"></canvas>
            <script>
                var ctx = document.getElementById('resultChart').getContext('2d');
                var resultChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Capoeira', 'Muay Thai', 'Jiu-Jitsu'],
                        datasets: [{
                            label: 'Porcentagem',
                            data: [
                                <?php echo $percentuais['capoeira']; ?>,
                                <?php echo $percentuais['muaythai']; ?>,
                                <?php echo $percentuais['jiujitsu']; ?>
                            ],
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.2)',
                                'rgba(54, 162, 235, 0.2)',
                                'rgba(75, 192, 192, 0.2)'
                            ],
                            borderColor: [
                                'rgba(255, 99, 132, 1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(75, 192, 192, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 10
                                }
                            }
                        }
                    }
                });
            </script>
            
            <a href="planos.html" class="btn-planos">Veja os Planos de Treinamento</a>
        </div>
    </main>
</body>
</html>