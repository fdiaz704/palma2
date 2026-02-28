<?php
require_once './modelo/Database.php';

$device_id = $_GET['device_id'] ?? null;

if (!$device_id) {
    die("El parámetro 'device_id' es obligatorio.");
}

$conn = Database::getConnection();

// Consultar datos de los últimos 30 días
$query = "
    SELECT DATE(day) as day, SUM(count_inbound) as count_inbound, 
           SUM(count_outbound) as count_outbound, SUM(count_total) as count_total
    FROM Aforador_day
    WHERE device_id = :device_id 
    AND day >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY day
    ORDER BY day ASC
";

$stmt = $conn->prepare($query);
$stmt->bindParam(':device_id', $device_id, PDO::PARAM_STR);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Si no hay datos, devolver un array vacío
if (!$rows) {
    echo json_encode(["labels" => [], "counts_inbound" => [], "counts_outbound" => [], "counts_total" => []]);
    exit;
}

// Preparar datos para la gráfica
$labels = array_column($rows, 'day');
$counts_inbound = array_column($rows, 'count_inbound');
$counts_outbound = array_column($rows, 'count_outbound');
$counts_total = array_column($rows, 'count_total');

echo json_encode([
    "labels" => $labels,
    "counts_inbound" => $counts_inbound,
    "counts_outbound" => $counts_outbound,
    "counts_total" => $counts_total
]);
?>
