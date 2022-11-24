<?php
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
$apcid= $_GET['apcid'];

$query = "SELECT * FROM PLAZAS WHERE pla_apbid=$apcid";
$result = filterRecord($query);
 
 function filterRecord($query)
 {
	 include("config.php");
	 $filter_result = mysqli_query($mysqli, $query);
	 $mysqli -> close();
	 return $filter_result;
 }

echo "
				<table border='1'>
				<tr>
				<th>Plaza</th>
				<th>Estatus</th>
				<th>Puerta</th>
				<th>Cargador</th>
				<th>Abrir</th>
				<th>Usuario</th>
				</tr>";
				
				while($row = mysqli_fetch_array($result))
				{
				echo "<tr>";
				echo "<td>" . $row['pla_id'] . "</td>";
				if ($row['pla_status'] == 0) {
				  echo "<td>" . "<img src='./images/icons8-green-circle-32.png' alt='Edit' title='Esta plaza no está en uso'>". "</td>";
				} elseif($row['pla_status'] == 1) {
				  echo "<td>" . "<img src='./images/icons8-yellow-circle-32.png' alt='Edit' title='Esta plaza está reservada'>". "</td>";
				} elseif($row['pla_status'] == 2) {
				  echo "<td>" . "<img src='./images/icons8-red-circle-32.png' alt='Edit' title='Esta plaza está en uso'>". "</td>";
				} 
				// echo "<td>" . "<img src='./images/icons8-green-circle-32.png' alt='Edit' title='Plaza no está en uso'>". "</td>";
				
				if ($row['pla_puerta_st']) {
				  echo "<td>" . "<img src='./images/icons8-red-circle-32.png' alt='Edit' title='Esta plaza tiene la puerta abierta'>". "</td>";
				} else {
				  echo "<td>" . "<img src='./images/icons8-green-circle-32.png' alt='Edit' title='Esta plaza tiene la puerta cerrada'>". "</td>";
				}
				
				// echo "<td>" . "<img src='./images/icons8-red-circle-32.png' alt='Edit' title='La puerta está abierta'>". "</td>";
				if ($row['pla_elect']) {
				  echo "<td>" . "<img src='./images/icons8-tick-box-32.png' alt='Edit' title='Esta plaza dispone de cargador eléctrico'>". "</td>";
				} else {
				  echo "<td>" . "<img src='./images/icons8-unchecked-checkbox-32.png' alt='Edit' title='Esta plaza no dispone de cargador eléctrico'>". "</td>";
				}
				echo "<td><a href='edit.php?id=1'><img src='./images/icons8-door-32.png' alt='Edit' title='Apertura remota de la puerta de la plaza'></a></td>";
				echo "<td>" . $row['pla_usuario']. "</td>";
				// echo "<td>" . $row['apbi_description'] . "</td>";
				// echo "<td>" . $row['apbi_longitud'] . "</td>";
				// echo "<td>" . $row['apbi_latitud'] . "</td>";
				// echo "<td><a href='edit.php?id=".$row['apbi_id']."'><img src='./images/icons8-Edit-32.png' alt='Edit'></a></td>";
				// echo "<td><a href='delete.php?id=".$row['apbi_id']."'><img src='./images/icons8-Trash-32.png' alt='Delete'></a></td>";
				// echo "<td><a href='print.php?id=".$row['ID']."'><img src='./images/icons8-Print-32.png' alt='Print'></a></td>";
				echo "</tr>";
				}
				echo "</table>";

?>