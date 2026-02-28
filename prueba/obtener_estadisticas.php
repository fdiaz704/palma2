<?php
require_once './modelo/Database.php';

$device_id = $_GET['device_id'] ?? null;

if (!$device_id) {
    http_response_code(400);
    echo json_encode(["error" => "device_id es requerido"]);
    exit;
}

$conn = Database::getConnection();

// Consultar datos de los últimos 7 días como ejemplo
$query = "
    SELECT DATE(day) as day, SUM(count_total) as count_total
    FROM Aforador_day
    WHERE device_id = :device_id
    GROUP BY DATE(day)
    ORDER BY day DESC
    LIMIT 7
";
$stmt = $conn->prepare($query);
$stmt->bindParam(':device_id', $device_id, PDO::PARAM_STR);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$labels = array_column($rows, 'day');
$counts = array_column($rows, 'count_total');

echo json_encode(["labels" => $labels, "counts" => $counts]);
