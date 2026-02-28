<?php
$servername = "localhost";
$username = "usrsmalcorcon";
$password = "bbddalcorcon63";
$dbname = "smalcorcon";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Obtener información de los lockers disponibles
$sql = "
    SELECT 
        p.pla_apbid AS apbi_id,
        a.apbi_description,
        a.apbi_latitud,
        a.apbi_longitud,
        COUNT(p.id) AS lockers_disponibles
    FROM 
        PLAZAS p
    JOIN 
        APARCABICIS a ON p.pla_apbid = a.apbi_id
    WHERE 
        p.pla_status = 0 -- Lockers disponibles
    GROUP BY 
        p.pla_apbid
";
$result = $conn->query($sql);

$lockers = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $lockers[] = $row;
    }
}

$conn->close();

header('Content-Type: application/json');
echo json_encode($lockers);
?>
