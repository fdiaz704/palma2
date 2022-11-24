<?php
	include("session.php");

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

.izquierda {
  grid-column: 1;
}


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
  <a href="users.php"><i class="fa fa-bicycle"></i></a> 
  <a class="active" href="registration.php"><i class="fa fa-plus"></i></a>
  <a href="print_all.php" target="_blank"><i class="fa fa-print"></i></a>
  <a href="logout.php"><i class="fa fa-power-off" style="color:red;"></i></a> 
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<h2>Registro de aparcabicis</h2>
<hr/>
<form action="register.php" method="POST">
<?php
  // <!-- <div class="container"> -->
    echo "<p>";
    echo "<label>Identificación</label>";
    echo"<input type='text' placeholder='Identificación del aparcabicis' name='id' required>";
    echo"</p><p>";
    echo "<label>Descripción</label>";
    echo"<input type='text' placeholder='Descripción aparcabicis' name='description' required>";
    echo"</p><p>";
    echo "<label>Propietario</label>";
    echo"<input type='text' placeholder='Propietario aparcabicis' name='propietario' required>";
    echo"</p><p>";
    echo"<label for=''>Dirección</label>";
    echo"<input type='text' placeholder='Dirección' name='address' required>";
    echo"</p><p>";
    echo "<label>Código Postal</label>";
    echo"<input type='text' placeholder='Código Postal' name='pc' required>";
    echo"</p><p>";
    echo "<label>Ciudad</label>";
    echo"<input type='text' placeholder='Ciudad' name='city' required>";
    echo"</p><p>";
    echo "<label>Pais</label>";
    echo"<input type='text' placeholder='País' name='country' required>";
    echo"</p><p>";
    echo "<label></label>";
    echo"<input type='hidden' name='prueba2'>";
    echo"</p><p>";
    echo "<label>Coordenadas: longitud</label>";
    echo"<input type='text' placeholder='Coordenadas: longitud' name='longitud' required>";
    echo"</p><p>";
    echo "<label>Latitud</label>";
    echo"<input type='text' placeholder='Coordenadas: latitud' name='latitud' required>";
    echo"</p><p>";
    echo "<label></label>";
    echo"<input type='hidden' name='prueba3'>";
    echo"</p><p>";
    echo "<label></label>";
    echo"<input type='hidden' name='prueba4'>";
    echo"</p><p>";
    echo "<label>Capacidad</label>";
    echo"<input type='number' placeholder='Capacidad (nro. de plazas)' name='capacity' required>";
    echo"</p><p>";
    echo "<label>Plazas con carga</label>";
    echo"<input type='text' placeholder='Plazas con carga' name='concarga' required>";
    echo"</p><p>";
    echo "<label>Plazas sin carga</label>";
    echo"<input type='text' placeholder='Plazas sin carga' name='sincarga' required>";
    echo"</p><p>";
    echo "<label></label>";
    echo"<input type='hidden' name='prueba'>";
    echo"</p><p>";
    echo"<input type='hidden' class='izquierda' placeholder='Plazas sin carga' name='blanco' required>";
    echo "<label>Tarifa diaria para plazas con cargador</label>";
    echo"<input type='text' placeholder='Costo diario plaza con cargador' name='costodiariocarga' required>";
    echo"</p><p>";
    echo "<label>Tarifa por hora para plazas con cargador</label>";
    echo"<input type='text' placeholder='Costo por hora plaza con cargador' name='costohoracarga' required>";
    echo"</p><p>";
    echo "<label>Tarifa diaria para plazas sin cargador</label>";
    echo"<input type='text' placeholder='costo diario plaza sin cargador' name='costodiarionocarga' required>";
    echo"</p><p>";
    echo "<label>Tarifa por hora para plazas sin cargador</label>";
    echo"<input type='text' placeholder='costo por hora plaza sin cargador' name='costohoranocarga' required>";
  	echo"</p";  
    ?>  
    <div class="clearfix">
      <button type="submit" class="signupbtn">Crear</button>
	  <button type="reset" class="cancelbtn">Cancelar</button>
    </div>
  <!-- </div> -->
</form>
<div class="vertical-center">
  <font size="+2"><b>R3smartcity</b></font>
  <font>Derechos Reservados 2021</font>

</div>
</body>
</html>