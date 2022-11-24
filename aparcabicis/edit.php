<?php
	include("session.php");
	include("config.php");
	$id = $_GET['id'];
?>
<!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="css/mystyle1.css" /> 
  
<style>

form {
  display: grid;
  grid-template-columns: auto auto auto auto;
  grid-gap: 2px;
}

p.derecha {
  grid-column: 2;
}

.izquierda {
  grid-column: 1;
}

.vertical-center {
  margin: 0;
  position: absolute;
  top: 95%;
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
  <a href="logout.php"><i class="fa fa-power-off" style="color:red;"></i></a> 
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<h2>Actualizar</h2>
<!-- <button type='button'><a href='https://localhost/aparcabicis/users1.php?id=1'>Ver habitáculos</a></button> -->

<!-- <form action="update.php" method="POST"> -->
  <form action="update.php" method="POST">
    <!-- <div class="container"> -->
      <?php
	$result = mysqli_query($mysqli,"SELECT * FROM APARCABICIS WHERE apbi_id ='$id'");

	while($row = mysqli_fetch_array($result))
	{
	  echo"<input type='hidden' name='id' value='{$row['apbi_id']}'>";
    echo "<p>";
    echo "<label>Descripción</label>";
    echo"<input type='text' placeholder='Descripción aparcabicis' name='description' value='{$row['apbi_description']}' required>";
    echo"</p><p>";
    echo"<label for=''>Dirección</label>";
    echo"<input type='text' placeholder='Dirección' name='address' value='{$row['apbi_address']}' required>";
    echo"</p><p>";
    echo "<label>Código Postal</label>";
    echo"<input type='text' placeholder='Código Postal' name='pc' value='{$row['apbi_pc']}' required>";
    echo"</p><p>";
    echo "<label>Ciudad</label>";
    echo"<input type='text' placeholder='Ciudad' name='city' value='{$row['apbi_city']}' required>";
    echo"</p><p>";
    echo "<label>Pais</label>";
    echo"<input type='text' placeholder='País' name='country' value='{$row['apbi_country']}' required>";
    echo"</p><p>";
    echo "<label>Coordenadas: longitud</label>";
    echo"<input type='text' placeholder='Coordenadas: longitud' name='longitud' value='{$row['apbi_longitud']}' required>";
    echo"</p><p>";
    echo "<label>Latitud</label>";
    echo"<input type='text' placeholder='Coordenadas: latitud' name='latitud' value='{$row['apbi_latitud']}' required>";
    echo"</p><p>";
    echo "<label>Capacidad</label>";
    echo"<input type='text' placeholder='Capacidad (nro. de plazas)' name='capacity' value='{$row['apbi_capacity']}' disabled>";
    echo"</p><p>";
    echo "<label>Plazas con carga</label>";
    echo"<input class='izquierda' type='text' placeholder='Plazas con carga' name='concarga' value='{$row['apbi_capcarga']}' disabled>";
    echo"</p><p>";
    echo "<label>Plazas con carga disponibles</label>";
    echo"<input type='text' placeholder='Plazas con carga disponibles' name='concargadis' value='{$row['apbi_cargadisp']}' disabled>";
    echo"</p><p>";
    echo "<label>Plazas sin carga</label>";
    echo"<input class='izquierda' type='text' placeholder='Plazas sin carga' name='sincarga' value='{$row['apbi_sincapcarga']}' disabled>";
    echo"</p><p>";
    echo "<label>Plazas sin carga disponibles</label>";
    echo"<input type='text' placeholder='Plazas sin carga disponibles' name='sincargadis' value='{$row['apbi_sincargadisp']}' disabled>";
    echo"</p><p>";
    echo "<label>Tarifa diaria para plazas con cargador</label>";
    echo"<input type='text' placeholder='Costo diario plaza con cargador' name='costodiariocarga' value='{$row['apbi_rentdailyelect']}' required>";
    echo"</p><p>";
    echo "<label>Tarifa por hora para plazas con cargador</label>";
    echo"<input type='text' placeholder='Costo por hora plaza con cargador' name='costohoracarga' value='{$row['apbi_renthourelect']}' required>";
    echo"</p><p>";
    echo "<label>Tarifa diaria para plazas sin cargador</label>";
    echo"<input type='text' placeholder='costo diario plaza sin cargador' name='costodiarionocarga' value='{$row['apbi_rentdailynoelect']}' required>";
    echo"</p><p>";
    echo "<label>Tarifa por hora para plazas sin cargador</label>";
    echo"<input type='text' placeholder='costo por hora plaza sin cargador' name='costohoranocarga' value='{$row['apbi_renhournoelect']}' required>";
  	echo"</p";
    // echo"<input type='date' name='birthdate' value='{$row['birthdate']}'required>";
    // echo"</label>";
    // echo"<input type='text' placeholder='Usuario' name='username' value='{$row['username']}' required>";
    // echo"<input type='password' placeholder='Nueva Contraseña' name='password' value='{$row['password']}' required>";
    echo"<div class='izquierda'>";
    echo"<button type='submit' class='signupbtn'>Actualizar</button>";
    echo "<button type='button'><a href='https://localhost/aparcabicis/users1.php?id=$row[apbi_id]'>Ver habitáculos</a></button>";
	  echo"</div>";
	}?>
  <!-- </div> -->
</form>
<div class="vertical-center">
  <font size="+2"><b>R3smartcity</b></font>
  <font>Derechos Reservados 2021</font>
  </div>
</body>
</html>
