<?php
	include("session.php");
	
    $valueToSearh = $_GET['id']; 
	if(isset($_POST['search']))
	{
		$query = "SELECT * FROM PLAZAS WHERE pla_apbid=$valueToSearh";
		$result = filterRecord($query);
	}
	else
	{
		$query = "SELECT * FROM PLAZAS WHERE pla_apbid=$valueToSearh";
		$result = filterRecord($query);
	}
	
	function filterRecord($query)
	{
		include("config.php");
		$filter_result = mysqli_query($mysqli, $query);
		return $filter_result;
	}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="css/mystyle1.css" /> 
<style>


.vertical-center {
  margin: 0;
  position: absolute;
  top: 90%;
  left: 40%;
  /* -ms-transform: translateY(-50%);
  transform: translateY(-50%); */
}
</style>

</head>
<body>

<div class="icon-bar">
  <a href="home.php"><i class="fa fa-home"></i></a> 
  <a class="active" href="users.php"><i class="fa fa-bicycle"></i></a> 
  <a href="registration.php"><i class="fa fa-plus"></i></a>
  <a href="print_all.php" target="_blank"><i class="fa fa-print"></i></a>
  <a href="logout.php"><i class="fa fa-power-off"></i></a> 
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<h2>HABITÁCULOS</h2>
<hr/>

<!-- <div class="container">

<form action="" method="POST">
<input type="search" name="valueToSearh" placeholder="Búsqueda">
<button type="submit" class="signupbtn" name="search" >Buscar</button>
</form> -->
<br />
<?php


echo "<table border='1'>
<tr>
<th>Nro. Plaza</th>
<th>Ocupado</th>
<th>Abierto</th>
<th>Cerrado</th>
<th>Usuario</th>
<th>Reservado</th>
<th>Vcto. reserva</th>
<th>Cargador elect.</th>
<th>Actualizar</th>
</tr>";
// echo $result;
while($row = mysqli_fetch_array($result))
{
echo "<tr>";
echo "<td>" . $row['pla_id'] . "</td>";
echo "<td>" . $row['pla_swocupado'] . "</td>";
echo "<td>" . $row['pla_apertura'] . "</td>";
echo "<td>" . $row['pla_cierre'] . "</td>";
echo "<td>" . $row['pla_email'] . "</td>";
echo "<td>" . $row['pla_reserv'] . "</td>";
echo "<td>" . $row['pla_vctoreserv'] . "</td>";
echo "<td>" . $row['pla_elect'] . "</td>";
echo "<td><a href='edit.php?id=".$row['pla_id']."'><img src='./images/icons8-Edit-32.png' alt='Edit'></a></td>";
// echo "<td><a href='delete.php?id=".$row['apbi_id']."'><img src='./images/icons8-Trash-32.png' alt='Delete'></a></td>";
// echo "<td><a href='print.php?id=".$row['ID']."'><img src='./images/icons8-Print-32.png' alt='Print'></a></td>";
echo "</tr>";
}
echo "</table>";

?>

<div class="vertical-center">
  <font size="+2"><b>R3smartcity</b></font>
  <font>Derechos Reservados 2022</font>

</div>

</body>
</html> 