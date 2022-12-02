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

$resAlumnos = $conexion->query("SELECT * FROM PLAZAS WHERE pla_apbid=524");

echo "<thead><tr><th class='text-center'>NUMERO APARCABICIS</th><th class='text-center'>LOCKER</th><th class='text-center'>ESTADO DE OCUPACION</th><th class='text-center'>ESTADO PUERTA</th></tr></thead><tbody>";

while ($filaAlumnos = $resAlumnos->fetch_array(MYSQLI_BOTH)) {
   if($filaAlumnos['pla_puerta_st']=="0"){
    $puerta='Cerrada';
   }else if($filaAlumnos['pla_puerta_st']=="1"){
    $puerta='Abierta';
   }
   if($filaAlumnos['pla_status']=="0"){
    $status="Disponible";
    $cstatus="tdisponible";
   }else if($filaAlumnos['pla_status']=="1"){
    $status="Reservada";
    $cstatus="treservada";
   } else if($filaAlumnos['pla_status']=="2"){
    $status="Ocupada";
    $cstatus="tocupada";
   }
    echo '<tr>
            <td class="text-center">' . $filaAlumnos['pla_apbid'] . '</td>
            <td class="text-center">' . $filaAlumnos['pla_id'] . '</td>
            <td class="text-center '.$cstatus.'">' . $status . '</td>
            <td class="text-center">' . $puerta . '</td>
            </tr>';
}
echo "</tbody>";
