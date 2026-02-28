<?php
require_once './modelo/Database.php';

$conn = Database::getConnection();

// Obtener la fecha seleccionada
$fechaSeleccionada = isset($_GET['date']) ? $_GET['date'] : null;

$query = "
    SELECT 
        aforador_id,
        ubicacion,
        fecha,
        total_dia
    FROM 
        aforador_resumen_diario
";

if ($fechaSeleccionada) {
    $query .= " WHERE fecha = :fecha";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':fecha', $fechaSeleccionada, PDO::PARAM_STR);
} else {
    $stmt = $conn->prepare($query);
}

$stmt->execute();
$resumenes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Procesar datos para extraer latitud y longitud
foreach ($resumenes as &$resumen) {
    if (!empty($resumen['ubicacion'])) {
        $coords = explode(',', $resumen['ubicacion']);
        if (count($coords) == 2) {
            $resumen['latitud'] = floatval($coords[0]);
            $resumen['longitud'] = floatval($coords[1]);
        } else {
            $resumen['latitud'] = null;
            $resumen['longitud'] = null;
        }
    } else {
        $resumen['latitud'] = null;
        $resumen['longitud'] = null;
    }
}

// Generar JSON
header('Content-Type: application/json');
echo json_encode($resumenes);
?>
