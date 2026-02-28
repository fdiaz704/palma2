<?php
$servername = "localhost";
$username = "palma";
$password = "usrpalmabd99";
$dbname = "palma";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT apbi_id, apbi_description, apbi_latitud, apbi_longitud FROM APARCABICIS";
$result = $conn->query($sql);

$aparcabicis = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $aparcabicis[] = $row;
    }
}
$conn->close();

header('Content-Type: application/json');
echo json_encode($aparcabicis);
