<?php
require_once './modelo/Database.php';

$device_id = $_GET['device_id'] ?? null;
$period = $_GET['period'] ?? 7;

if (!$device_id) {
    die(json_encode(["error" => "El parámetro 'device_id' es obligatorio."]));
}

$conn = Database::getConnection();

if ($period == 1) {
    // Si es el último día, agrupar por horas
    $query = "
        SELECT HOUR(timestamp) as hora, COUNT(*) as count_total
        FROM Aforador_events
        WHERE device_id = :device_id
        AND DATE(timestamp) = CURDATE()
        GROUP BY HOUR(timestamp)
        ORDER BY hora ASC
    ";
} else {
    // Si es más de un día, agrupar por fecha
    $query = "
        SELECT DATE(day) as day, SUM(count_total) as count_total
        FROM Aforador_day
        WHERE device_id = :device_id
        AND day >= DATE_SUB(CURDATE(), INTERVAL :period DAY)
        GROUP BY DATE(day)
        ORDER BY day ASC
    ";
}

$stmt = $conn->prepare($query);
$stmt->bindParam(':device_id', $device_id, PDO::PARAM_STR);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Convertir datos para Chart.js
if ($period == 1) {
    $labels = array_map(fn($row) => $row['hora'] . ":00", $rows);
} else {
    $labels = array_column($rows, 'day');
}

$counts = array_column($rows, 'count_total');

echo json_encode(["labels" => $labels, "counts" => $counts]);
?>
