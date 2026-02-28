<?php
    $servername = "localhost";
    $username = "palma";
    $password = "usrpalmabd99";
    $dbname = "palma";

    // Crear conexión
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Revisar conexión
    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }
?>
