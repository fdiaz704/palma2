<?php
error_reporting(E_ERROR);
////////////////// CONEXION A LA BASE DE DATOS ////////////////////////////////////
// $host="localhost";
// $usuario="albacete";
// $contraseña="H#08rpi9";
// $base="qabx834";

// $conexion= new mysqli($host, $usuario, $contraseña, $base);
// if ($conexion -> connect_errno)
// {
// 	die("Fallo la conexion:(".$conexion -> mysqli_connect_errno().")".$conexion-> 
// 		mysqli_connect_error());
// }

// /////////////////////// CONSULTA A LA BASE DE DATOS ////////////////////////
// $resAlumnos=$conexion->query("SELECT * FROM PLAZAS");


///TABLA DONDE SE DESPLIEGAN LOS REGISTROS //////////////////////////////
// $apcbi= $_GET['apcbi'];
// $apcid= $_GET['apcid'];

$query = "UPDATE PLAZAS SET pla_elect = 1 WHERE pla_apbid=524";
$result = filterRecord($query);
$query = "UPDATE PLAZAS SET pla_status = 2 WHERE pla_apbid=524 AND pla_id=7";
// $query = "UPDATE PLAZAS SET pla_status = 0 WHERE pla_apbid=524";
$result = filterRecord($query);
 
 function filterRecord($query)
 {
	 include("config.php");
	 $filter_result = mysqli_query($mysqli, $query);
	 $mysqli -> close();
	 return $filter_result;
 }


?>