<?php
require_once './modelo/Database.php';

$device_id = $_GET['device_id'] ?? null;

if (!$device_id) {
    die(json_encode(["error" => "El parámetro 'device_id' es obligatorio."]));
}

$conn = Database::getConnection();

// Consultar datos por horas para el último día
$query = "
    SELECT HOUR(timestamp) as hora, COUNT(*) as count_total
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

$labels = array_map(fn($row) => $row['hora'] . ":00", $rows);
$counts = array_column($rows, 'count_total');

echo json_encode(["labels" => $labels, "counts" => $counts]);
?>
