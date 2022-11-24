<?php
include("config.php");
include("session.php");

$apbi_id = $_POST['id'];
$apbi_description = $_POST['description'];
$apbi_address = $_POST['address'];
$apbi_pc = $_POST['pc'];
$apbi_city = $_POST['city'];
$apbi_country = $_POST['country'];
$apbi_capacity = $_POST['capacity'];
$apbi_concarga = $_POST['concarga'];
$apbi_sincarga = $_POST['sincarga'];
// $apbi_concargadis = $_POST['concargadis'];
$apbi_latitud = $_POST['latitud'];
$apbi_longitud = $_POST['longitud'];
$apbi_rentdailyelect = $_POST['costodiariocarga'];
$apbi_renthourelect = $_POST['costohoracarga'];
$apbi_rentdailynoelect = $_POST['costodiarionocarga'];
$apbi_renthournoelect = $_POST['costohoranocarga'];
echo $apbi_id;
$sql = "INSERT INTO 
APARCABICIS(apbi_id, apbi_description, apbi_address, apbi_pc, apbi_city, apbi_country, apbi_capacity, apbi_capcarga, apbi_cargadisp, apbi_latitud, apbi_longitud, apbi_sincapcarga, apbi_sincargadisp, apbi_rentdailyelect, apbi_renthourelect, apbi_rentdailynoelect, apbi_renhournoelect) 
VALUES('$apbi_id', '$apbi_description', '$apbi_address', '$apbi_pc', '$apbi_city', '$apbi_country', '$apbi_capacity', '$apbi_concarga', '$apbi_concarga', '$apbi_latitud', '$apbi_longitud', '$apbi_sincarga', '$apbi_sincarga', '$apbi_rentdailyelect','$apbi_renthourelect', '$apbi_rentdailynoelect', '$apbi_renthournoelect')";
// APARCABICIS(apbi_id, apbi_description, apbi_address, apbi_pc, apbi_city, apbi_country, 
// apbi_capacity, apbi_concarga, apbi_latitud, apbi_longitud, apbi_costodiariocarga, apbi_costohoracarga, apbi_costodiarionocarga, apbi_costohoranocarga) 
// VALUES('$apbi_id', '$apbi_description', '$apbi_address', '$apbi_pc', '$apbi_city', '$apbi_country', '$apbi_capacity', '$apbi_concarga', '$apbi_latitud', '$apbi_longitud', 
// '$apbi_rentdailyelect','$apbi_renthourelect', '$apbi_rentdailynoelect', '$apbi_renthournoelect')";
if(mysqli_query($mysqli, $sql)){
	for ($x = 1; $x <= $apbi_capacity; $x++) {
		$sql1 = "INSERT INTO 
		PLAZAS(pla_apbid, pla_id) 
		VALUES('$apbi_id', '$x')";
		if(mysqli_query($mysqli, $sql1)) {
			echo "The number is: $x <br>";
		}
	  }
    echo '<script language="javascript">';
	echo 'alert("Nueva linea agregada");';
	echo 'window.location="index.php";';
	echo '</script>';
	
} else {
	echo $apbi_id;
	// echo '<script language="javascript">';
	// echo 'alert("Linea duplicada!");';
	// echo 'window.location="registration.php";';
	// echo '</script>';
	exit();
}
?>