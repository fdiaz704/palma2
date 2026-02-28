<?php
$servername = "localhost";
$username = "usrsmalcorcon";
$password = "bbddalcorcon63";
$dbname = "smalcorcon";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT apbi_id, apbi_description, apbi_latitud, apbi_longitud, apbi_sincapcarga, apbi_sincargadisp, Ileds, Fleds, voltaje, alarma_sai FROM APARCABICIS";
$result = $conn->query($sql);

$aparcabicis = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $aparcabicis[] = $row;
    }
}

$conn->close();

echo json_encode($aparcabicis);
?>
