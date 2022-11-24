<?php
    $host="localhost";
    $usuario="albacete";
    $contraseña="H#08rpi9";
    $base="qabx834";
    
    $conexion= new mysqli($host, $usuario, $contraseña, $base);
    if ($conexion -> connect_errno)
    {
        die("Fallo la conexion:(".$conexion -> mysqli_connect_errno().")".$conexion-> 
            mysqli_connect_error());
    }
    
    $resAlumnos=$conexion->query("SELECT * FROM PLAZAS");

    while ($filaAlumnos = $resAlumnos->fetch_array(MYSQLI_BOTH))
    {
        echo'<tr>
            <td>'.$filaAlumnos['pla_apbid'].'</td>
            <td>'.$filaAlumnos['pla_id'].'</td>
            <td>'.$filaAlumnos['pla_status'].'</td>
            <td>'.$filaAlumnos['pla_puerta_st'].'</td>
            </tr>';
    }
?>