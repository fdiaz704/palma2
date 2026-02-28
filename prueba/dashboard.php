<?php

session_start();
if (!isset($_SESSION['autenticado'])) {
    header("Location: index.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Aforadores</title>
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
        }

        h1 {
            color: #b01c2e;
            text-align: center;
        }

        .aforador-card {
            background-color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            padding: 20px;
        }

        .aforador-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .aforador-header h2 {
            margin: 0;
            color: #333;
        }

        .mini-chart-container {
            width: 100%;
            max-width: 400px;
            height: 200px;
        }

        .aforador-buttons {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
        }

        .aforador-buttons a {
            text-decoration: none;
            padding: 10px 20px;
            font-size: 16px;
            color: white;
            border-radius: 5px;
            display: inline-block;
            transition: background-color 0.3s ease;
        }

        .aforador-buttons a.btn-daily {
            background-color: #28a745;
        }

        .aforador-buttons a.btn-weekly {
            background-color: #ffc107;
            color: #333;
        }

        .aforador-buttons a.btn-monthly {
            background-color: #17a2b8;
        }

        .aforador-buttons a:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container">
    <h1>Dashboard de Aforadores</h1>

    <?php
    require_once './modelo/Database.php';

    $conn = Database::getConnection();
    $query = "SELECT device_id, location FROM Aforador_devices";
    $stmt = $conn->query($query);
    $aforadores = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($aforadores as $aforador):
        $device_id = htmlspecialchars($aforador['device_id']);
        $location = htmlspecialchars($aforador['location']);

        // Reemplazar ubicaciones específicas con nombres más descriptivos
        if ($location == "40.349784, -3.831671") {
            $location = "Alcorcón Central";
        } elseif ($location == "40.345700, -3.811499") {
            $location = "Puerta del Sur";
        }
    ?>
        <div class="aforador-card">
            <div class="aforador-header">
                <h2>Aforador ID: <?php echo $device_id; ?> (<?php echo $location; ?>)</h2>
                <div class="mini-chart-container">
                    <canvas id="mini-chart-<?php echo $device_id; ?>"></canvas>
                </div>
            </div>
            <div class="aforador-buttons">
                <a href="grafica_aforador_dia_detalle.php?device_id=<?php echo $device_id; ?>" class="btn-daily">Último Día</a>
                <a href="grafica_aforador_7dias_detalle.php?device_id=<?php echo $device_id; ?>" class="btn-weekly">Últimos 7 Días</a>
                <a href="grafica_aforador_30dias_detalle.php?device_id=<?php echo $device_id; ?>" class="btn-monthly">Últimos 30 Días</a>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('mini-chart-<?php echo $device_id; ?>').getContext('2d');

                fetch(`./grafica_aforador_dia.php?device_id=<?php echo $device_id; ?>`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.labels.length === 0) {
                            ctx.canvas.parentElement.innerHTML = "<p style='text-align:center; font-size:18px; color:#b01c2e;'>No hay datos disponibles.</p>";
                            return;
                        }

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
                                    legend: { display: false }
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
    <?php endforeach; ?>
</div>
<?php include 'footer.php'; ?>  
</body>
</html>
