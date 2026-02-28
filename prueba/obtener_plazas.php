<?php
// Configuración de la base de datos
$servername = "localhost";
$username = "usrsmalcorcon";
$password = "bbddalcorcon63";
$dbname = "smalcorcon";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Verificar si se ha proporcionado el parámetro 'apbid'
if (isset($_GET['apbid']) && is_numeric($_GET['apbid'])) {
    $pla_apbid = $_GET['apbid']; // Obtener el valor de 'apbid' de la URL
} else {
    die("Falta el parámetro 'apbid' o no es válido.");
}

// Consulta para obtener los datos de las plazas del aparcabicis correspondiente
$sql = "SELECT pla_apbid, pla_id, pla_updatetime, pla_status, pla_usuario, pla_puerta_st, pla_vctoreserv 
        FROM PLAZAS WHERE pla_apbid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $pla_apbid); // Enlazar el parámetro a la consulta
$stmt->execute();
$result = $stmt->get_result();

$plazas = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $plazas[] = $row;
    }
}

$stmt->close();
$conn->close();

echo json_encode($plazas);
?>
