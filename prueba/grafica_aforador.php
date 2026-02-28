<?php
require_once './modelo/Database.php';

$device_id = $_GET['device_id'] ?? null;
$period = $_GET['period'] ?? 7;

if (!$device_id) {
    die("device_id es requerido.");
}

$conn = Database::getConnection();

// Consultar datos según el período seleccionado
$query = "
    SELECT DATE(day) as day, SUM(count_total) as count_total
    FROM Aforador_day
    WHERE device_id = :device_id
    AND day >= DATE_SUB(CURDATE(), INTERVAL :period DAY)
    GROUP BY DATE(day)
    ORDER BY day ASC
";
$stmt = $conn->prepare($query);
$stmt->bindParam(':device_id', $device_id, PDO::PARAM_STR);
$stmt->bindParam(':period', $period, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$labels = array_column($rows, 'day');
$counts = array_column($rows, 'count_total');

echo json_encode(["labels" => $labels, "counts" => $counts]);
?>
