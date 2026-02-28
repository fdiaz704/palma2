<?php
require_once './modelo/Database.php';

$conn = Database::getConnection();
$query = "SELECT device_id FROM Aforador_devices";
$stmt = $conn->query($query);

$devices = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($devices);
?>
