<?php
	error_reporting(E_ERROR);
	include("session.php");

	
	if(isset($_POST['search']))
	{
		$valueToSearh = $_POST['valueToSearh']; 
		$query = "SELECT * FROM APARCABICIS WHERE apbi_id=$valueToSearh";
		$result = filterRecord($query);
		if(empty($result)) {
			$query = "SELECT * FROM APARCABICIS WHERE apbi_description LIKE '%$valueToSearh%'";
			$result = filterRecord($query);
		}
	}
	else
	{
		$query = "SELECT * FROM APARCABICIS";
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
  <a class="logo" href=""><img src="./images/emisalbamenu.png"></a> 
  <a href="home.php"><i class="fa fa-home"></i></a> 
  <a class="active" href="users.php"><i class="fa fa-bicycle"></i></a> 
  <a href="registration.php"><i class="fa fa-plus"></i></a>
  <a href="print_all.php" target="_blank"><i class="fa fa-print"></i></a>
  <a href="logout.php"><i class="fa fa-power-off" style="color:red;"></i></a> 
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<h2>APARCABICIS</h2>
<hr/>

<div class="container">

	
	<form action="" method="POST">
	<div class="containeruno">
<input type="search" name="valueToSearh" placeholder="Búsqueda">
<button type="submit" class="signupbtn" name="search" >Buscar</button>
</div>
</form>
<br />
<?php


echo "<table border='1'>
<tr>
<th>Id</th>
<th>Descripción</th>
<th>longitud</th>
<th>latitud</th>
<th>dirección</th>
<th>ciudad</th>
<th>Actualizar</th>
</tr>";
// echo $result;
while($row = mysqli_fetch_array($result))
{
echo "<tr>";
echo "<td>" . $row['apbi_id'] . "</td>";
echo "<td>" . $row['apbi_description'] . "</td>";
echo "<td>" . $row['apbi_longitud'] . "</td>";
echo "<td>" . $row['apbi_latitud'] . "</td>";
echo "<td>" . $row['apbi_address'] . "</td>";
echo "<td>" . $row['apbi_city'] . "</td>";
echo "<td><a href='edit.php?id=".$row['apbi_id']."'><img src='./images/icons8-Edit-32.png' alt='Edit'></a></td>";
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