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
    <title>Estadísticas Aforadores</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h1 {
            text-align: center;
            color: #343a40;
            margin-bottom: 20px;
        }

        .form-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .form-container label {
            margin-right: 10px;
            color: #343a40;
        }

        .form-container select, 
        .form-container input, 
        .form-container button {
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }

        .form-container button {
            background-color: #007bff;
            color: #fff;
            cursor: pointer;
            margin-left: 10px;
        }

        .form-container button:hover {
            background-color: #0056b3;
        }

        .export-btn {
            background-color: #28a745;
            color: #fff;
        }

        .export-btn:hover {
            background-color: #218838;
        }

        .chart-container {
            width: 100%;
            margin-bottom: 30px;
        }

        canvas {
            max-width: 100%;
            height: 400px;
        }

        footer {
    background-color: #b01c2e;
    color: white;
    text-align: center;
    padding: 10px 0;
    position: fixed;
    bottom: 0;
    width: 100%;
    z-index: 1;
}

.footer-logo {
    width: 100px; 
    height: auto; 
}

header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #b01c2e; 
    padding: 10px 20px;
    color: #ffffff; 
}

.logo {
    display: flex;
    align-items: center;
}

.logo img {
    width: 150px; 
    height: auto;
}

nav {
    flex: 1; 
}

nav ul {
    list-style: none;
    display: flex;
    justify-content: flex-start; 
    padding-left: 15px; 
}

nav ul li {
    margin: 0 10px;
}

nav ul li a {
    text-decoration: none;
    color: #ffffff; 
    font-family: 'Oswald', sans-serif;
    padding: 0px 1px; 
    font-size: 12px; 
}

nav ul li a:hover {
    text-decoration: underline;
}

/* Estilos desplegable */
.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-content {
    display: none;
    position: absolute;
    background-color: #f9f9f9;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1; 
}

.dropdown-content a {
    color: black;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    font-family: 'Oswald', sans-serif;
}

.dropdown-content a:hover {
    background-color: #f1f1f1;
}

.dropdown:hover .dropdown-content {
    display: block;
}

.dropdown:hover .dropbtn {
    text-decoration: underline;
}

.user-info {
    display: flex;
    align-items: center;
    justify-content: flex-end;
}

.user-info span {
    margin-right: 10px;
    font-family: 'Roboto', sans-serif;
}

.btn-logout {
    background-color: #ffffff; 
    color: #b01c2e;
    border: 1px solid #b01c2e; 
    padding: 5px 10px;
    border-radius: 4px;
    cursor: pointer;
    font-family: 'Oswald', sans-serif;
}

.btn-logout:hover {
    background-color: #b01c2e; 
    color: #ffffff; 
    border: 1px solid #ffffff; 
}
    </style>
</head>
<body>
<?php include 'menu.php'; ?>
<div class="container">
    <h1>Estadísticas de Aforadores</h1>
    <div class="form-container">
        <div>
            <label for="device_id">Aforador:</label>
            <select id="device_id">
                <option value="1">Aforador 1</option>
                <option value="2">Aforador 2</option>
            </select>

            <label for="start_date">Desde:</label>
            <input type="date" id="start_date">

            <label for="end_date">Hasta:</label>
            <input type="date" id="end_date">

            <label for="group_by">Agrupar por:</label>
            <select id="group_by">
                <option value="day">Día</option>
                <option value="month">Mes</option>
            </select>
        </div>
        <div>
            <button id="fetch_data">Generar</button>
            <button id="export_data" class="export-btn">Exportar a Excel</button>
        </div>
    </div>

    <div class="chart-container">
        <canvas id="statisticsChart"></canvas>
    </div>
</div>

<?php include 'footer.php'; ?>  

<script>
    let chartInstance;

    function createChart(labels, values) {
        const ctx = document.getElementById('statisticsChart').getContext('2d');
        if (chartInstance) {
            chartInstance.destroy();
        }
        chartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Conteo Total',
                    data: values,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderWidth: 2,
                    pointRadius: 3,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: true, position: 'top' }
                },
                scales: {
                    x: { title: { display: true, text: 'Tiempo' } },
                    y: { title: { display: true, text: 'Conteo Total' }, beginAtZero: true }
                }
            }
        });
    }

    function fetchData() {
        const device_id = $('#device_id').val();
        const start_date = $('#start_date').val();
        const end_date = $('#end_date').val();
        const group_by = $('#group_by').val();

        fetch('./get_statistics.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ device_id, start_date, end_date, group_by })
        })
        .then(response => response.json())
        .then(data => {
            if (data.labels.length === 0 || data.values.length === 0) {
                alert('No hay datos disponibles para los parámetros seleccionados.');
            } else {
                createChart(data.labels, data.values);
            }
        })
        .catch(error => console.error('Error al obtener estadísticas:', error));
    }

    function exportData() {
        const device_id = $('#device_id').val();
        const start_date = $('#start_date').val();
        const end_date = $('#end_date').val();
        const group_by = $('#group_by').val();

        const url = `./export_statistics.php?device_id=${device_id}&start_date=${start_date}&end_date=${end_date}&group_by=${group_by}`;
        window.location.href = url;
    }

    $('#fetch_data').on('click', fetchData);
    $('#export_data').on('click', exportData);
</script>
</body>
</html>

