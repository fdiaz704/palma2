<?php
require_once './modelo/Database.php';

$device_id = $_GET['device_id'] ?? null;

if (!$device_id) {
    die("El parámetro 'device_id' es obligatorio.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Aforador - Último Día</title>
    <link rel="stylesheet" href="./estilo/estilo.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            padding: 20px;
            max-width: 1200px;
            margin: auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #b01c2e;
            text-align: center;
        }

        .chart-container {
            position: relative;
            margin: 20px auto;
            height: 400px;
            width: 100%;
        }
    </style>
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container">
    <h1>Detalle del Aforador ID: <?php echo htmlspecialchars($device_id); ?> - Último Día</h1>
    <div class="chart-container">
        <canvas id="aforadorChart"></canvas>
    </div>
</div>

<script>
    
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('aforadorChart').getContext('2d');

        fetch(`./grafica_aforador_dia.php?device_id=<?php echo $device_id; ?>`)
            .then(response => response.json())
            .then(data => {
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [
                            {
                                label: 'Entradas',
                                data: data.counts_inbound,
                                borderColor: 'rgba(75, 192, 192, 1)',
                                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                fill: true,
                            },
                            {
                                label: 'Salidas',
                                data: data.counts_outbound,
                                borderColor: 'rgba(255, 99, 132, 1)',
                                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                                fill: true,
                            },
                            {
                                label: 'Total',
                                data: data.counts_total,
                                borderColor: 'rgba(54, 162, 235, 1)',
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                fill: true,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: true }
                        },
                        scales: {
                            x: { title: { display: true, text: 'Hora' } },
                            y: { title: { display: true, text: 'Conteo' }, beginAtZero: true }
                        }
                    }
                });
            })
            .catch(error => console.error('Error al cargar los datos:', error));
    });
</script>



</body>
</html>
