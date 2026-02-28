<?php
$servername = "localhost";
$username = "palma";
$password = "usrpalmabd99";
$dbname = "palma";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "
    SELECT 
        a.id AS locker_id,
        a.descripcion,
        a.latitud,
        a.longitud,
        COUNT(p.id) AS lockers_disponibles
    FROM 
        plazas p
    JOIN 
        aparcabicis a ON p.aparcabicis_id = a.id
    WHERE 
        p.estado = 0 -- Lockers disponibles
    GROUP BY 
        p.aparcabicis_id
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
