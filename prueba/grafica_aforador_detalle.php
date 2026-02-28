<?php
require_once './modelo/Database.php';

$device_id = $_GET['device_id'] ?? null;
$period = $_GET['period'] ?? 7;

if (!$device_id) {
    die("El parámetro 'device_id' es obligatorio.");
}

$conn = Database::getConnection();

// Consultar datos según el período seleccionado
$query = "
    SELECT DATE(day) as day, count_inbound, count_outbound, count_total
    FROM Aforador_day
    WHERE device_id = :device_id
    AND day >= DATE_SUB(CURDATE(), INTERVAL :period DAY)
    ORDER BY day ASC
";
$stmt = $conn->prepare($query);
$stmt->bindParam(':device_id', $device_id, PDO::PARAM_STR);
$stmt->bindParam(':period', $period, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$labels = array_column($rows, 'day');
$counts_inbound = array_column($rows, 'count_inbound');
$counts_outbound = array_column($rows, 'count_outbound');
$counts_total = array_column($rows, 'count_total');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Aforador</title>
    <link rel="stylesheet" href="./estilo/estilo.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #b01c2e;
            color: white;
        }

        .btn-export {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
            display: block;
        }

        .btn-export:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container">
    <h1>Detalle del Aforador ID: <?php echo htmlspecialchars($device_id); ?></h1>
    <div class="chart-container">
        <canvas id="aforadorChart"></canvas>
    </div>

    <button class="btn-export" id="exportTable">Exportar a Excel</button>

    <table id="dataTable">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Entradas</th>
                <th>Salidas</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['day']); ?></td>
                    <td><?php echo htmlspecialchars($row['count_inbound']); ?></td>
                    <td><?php echo htmlspecialchars($row['count_outbound']); ?></td>
                    <td><?php echo htmlspecialchars($row['count_total']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('aforadorChart').getContext('2d');
        const labels = <?php echo json_encode($labels); ?>;
        const countsInbound = <?php echo json_encode($counts_inbound); ?>;
        const countsOutbound = <?php echo json_encode($counts_outbound); ?>;
        const countsTotal = <?php echo json_encode($counts_total); ?>;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Entradas',
                        data: countsInbound,
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        fill: true,
                    },
                    {
                        label: 'Salidas',
                        data: countsOutbound,
                        borderColor: 'rgba(255, 99, 132, 1)',
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        fill: true,
                    },
                    {
                        label: 'Total',
                        data: countsTotal,
                        borderColor: 'rgba(54, 162, 235, 1)',
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        fill: true,
                    },
                ],
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: true }
                },
                scales: {
                    x: { title: { display: true, text: 'Fecha' } },
                    y: { title: { display: true, text: 'Conteo' }, beginAtZero: true }
                }
            }
        });

        document.getElementById('exportTable').addEventListener('click', function() {
            const table = document.getElementById('dataTable');
            const workbook = XLSX.utils.table_to_book(table, { sheet: "Datos" });
            XLSX.writeFile(workbook, `aforador_<?php echo $device_id; ?>_detalle.xlsx`);
        });
    });
</script>
</body>
</html>
