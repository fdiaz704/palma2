<?php
// Configuración de la conexión a la base de datos
$servername = 'albacete.r3smartcityvmp.com';
$username = 'albacete';
$password = 'H#08rpi9';
$dbname = 'qabx834';

// Conexión a la base de datos
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die('Error en la conexión a la base de datos: ' . $conn->connect_error);
}


  

    $sql = "SELECT * FROM USUARIOS";
    $result = $conn->query($sql);
    $data = array();

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }

    echo json_encode($data);

    $conn->close();
?>

