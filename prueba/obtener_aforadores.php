<?php
require_once './modelo/Database.php';

$conn = Database::getConnection();

// Consulta para obtener los datos de los aforadores y sus conteos totales
$query = "
    SELECT 
        d.device_id,
        d.location,
        MAX(day.count_total) AS count_total
    FROM 
        Aforador_devices d
    LEFT JOIN 
        Aforador_day day ON d.device_id = day.device_id
    GROUP BY 
        d.device_id, d.location
";

$stmt = $conn->prepare($query);
$stmt->execute();
$aforadores = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Procesar las coordenadas de la ubicación
foreach ($aforadores as &$aforador) {
    $coords = explode(',', $aforador['location']);
    $aforador['latitud'] = isset($coords[0]) ? trim($coords[0]) : null;
    $aforador['longitud'] = isset($coords[1]) ? trim($coords[1]) : null;
}
 
// Generar JSON
header('Content-Type: application/json');
echo json_encode($aforadores);
