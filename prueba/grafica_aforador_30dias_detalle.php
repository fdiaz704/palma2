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
    <title>Detalle del Aforador (Últimos 30 días)</title>
    <link rel="stylesheet" href="./estilo/estilo.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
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
    <h1>Detalle del Aforador ID: <?php echo htmlspecialchars($device_id); ?> (Últimos 30 días)</h1>
    <div class="chart-container">
        <canvas id="aforadorChart"></canvas>
    </div>

    <button class="btn-export" onclick="exportTableToExcel('dataTable', 'aforador_<?php echo $device_id; ?>30d_detalle')">Exportar a Excel</button>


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
        </tbody>
    </table>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('aforadorChart').getContext('2d');
        const deviceId = "<?php echo $device_id; ?>";

        fetch(`./grafica_aforador_30dias.php?device_id=${deviceId}`)
            .then(response => response.json())
            .then(data => {
                if (data.labels.length === 0) {
                    document.getElementById('aforadorChart').parentElement.innerHTML = "<p style='text-align:center; font-size:18px; color:#b01c2e;'>No hay datos disponibles.</p>";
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
                            legend: { display: true }
                        },
                        scales: {
                            x: { title: { display: true, text: 'Día' } },
                            y: { title: { display: true, text: 'Conteo' }, beginAtZero: true }
                        }
                    }
                });

                // Llenar la tabla con datos
                const tbody = document.getElementById("dataTable").getElementsByTagName("tbody")[0];
                for (let i = 0; i < data.labels.length; i++) {
                    let row = tbody.insertRow();
                    row.insertCell(0).innerText = data.labels[i];
                    row.insertCell(1).innerText = data.counts_inbound[i];
                    row.insertCell(2).innerText = data.counts_outbound[i];
                    row.insertCell(3).innerText = data.counts_total[i];
                }
            })
            .catch(error => console.error('Error al cargar los datos:', error));
    });
</script>
<script>
function exportTableToExcel(tableID, filename = '') {
    let table = document.getElementById(tableID);
    if (!table) {
        alert("Tabla no encontrada.");
        return;
    }

    let wb = XLSX.utils.book_new();
    let ws = XLSX.utils.table_to_sheet(table);
    XLSX.utils.book_append_sheet(wb, ws, "Datos");

    XLSX.writeFile(wb, filename + ".xlsx");
}
</script>
</body>
</html>
