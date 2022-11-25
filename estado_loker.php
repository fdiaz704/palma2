<?php
$host = "albacete.r3smartcityvmp.com:3306";
$usuario = "albacete";
$contraseña = "H#08rpi9";
$base = "qabx834";

$conexion = new mysqli($host, $usuario, $contraseña, $base);
if ($conexion->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

$resAlumnos = $conexion->query("SELECT * FROM PLAZAS");

echo "<thead><tr><th>NUMERO APARCABICIS</th><th>LOCKER</th><th>ESTADO DE OCUPACION</th><th>ESTADO PUERTA</th></tr></thead><tbody>";

while ($filaAlumnos = $resAlumnos->fetch_array(MYSQLI_BOTH)) {
    echo '<tr>
            <td>' . $filaAlumnos['pla_apbid'] . '</td>
            <td>' . $filaAlumnos['pla_id'] . '</td>
            <td>' . $filaAlumnos['pla_status'] . '</td>
            <td>' . $filaAlumnos['pla_puerta_st'] . '</td>
            </tr>';
}
echo "</tbody>";
