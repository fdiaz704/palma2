<?php
require_once './modelo/Database.php';

$device_id = $_GET['device_id'] ?? null;

if (!$device_id) {
    die("El parámetro 'device_id' es obligatorio.");
}

$conn = Database::getConnection();

// Consultar datos de hoy, agrupados por hora
$query = "
    SELECT HOUR(timestamp) as hora, 
           SUM(CASE WHEN direction = 'inbound' THEN 1 ELSE 0 END) as count_inbound,
           SUM(CASE WHEN direction = 'outbound' THEN 1 ELSE 0 END) as count_outbound,
           COUNT(*) as count_total
    FROM Aforador_events
    WHERE device_id = :device_id 
    AND DATE(timestamp) = CURDATE()
    GROUP BY HOUR(timestamp)
    ORDER BY hora ASC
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
$labels = array_map(fn($row) => str_pad($row['hora'], 2, "0", STR_PAD_LEFT) . ":00", $rows);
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
