<?php
include("config.php");
include("session.php");

$apbi_id = $_POST['id'];
$apbi_description = $_POST['description'];
$apbi_address = $_POST['address'];
$apbi_pc = $_POST['pc'];
$apbi_city = $_POST['city'];
$apbi_country = $_POST['country'];
// $apbi_capacity = $_POST['capacity'];
// $apbi_concarga = $_POST['concarga'];
// $apbi_concargadis = $_POST['concargadis'];
// $apbi_concargadis = $_POST['concargadis'];
$apbi_latitud = $_POST['latitud'];
$apbi_longitud = $_POST['longitud'];
$apbi_rentdailyelect = $_POST['costodiariocarga'];
$apbi_renthourelect = $_POST['costohoracarga'];
$apbi_rentdailynoelect = $_POST['costodiarionocarga'];
$apbi_renthournoelect = $_POST['costohoranocarga'];

echo $apbi_id;

// $sql = "UPDATE APARCABICIS SET apbi_description='$apbi_description', apbi_address='$apbi_address',  apbi_pc='$apbi_pc', apbi_city='$apbi_city', apbi_country='$apbi_country', apbi_latitud='$apbi_latitud', apbi_longitud='$apbi_longitud', apbi_rentdailyelect='$apbi_rentdailyelect', apbi_renthourelect='$apbi_renthourelect', apbi_rentdailynoelect='$apbi_rentdailynoelect', apbi_renthournoelect='$apbi_renthournoelect' WHERE apbi_id = '$apbi_id'";
$sql = "
UPDATE APARCABICIS 
SET apbi_description='$apbi_description', apbi_address='$apbi_address', apbi_pc='$apbi_pc', apbi_city='$apbi_city'
, apbi_country='$apbi_country',apbi_latitud='$apbi_latitud', apbi_longitud='$apbi_longitud', apbi_rentdailyelect='$apbi_rentdailyelect'
, apbi_renthourelect='$apbi_renthourelect', apbi_rentdailynoelect='$apbi_rentdailynoelect', apbi_renhournoelect='$apbi_renthournoelect'
WHERE apbi_id = '$apbi_id'
";

if(mysqli_query($mysqli, $sql)){
    echo '<script language="javascript">';
	echo 'alert("Registro actualizado éxitosamente");';
	echo 'window.location="users.php";';
	echo '</script>';
	
} else {
	echo '<script language="javascript">';
	echo 'alert("Error en proceso de actualización de registro!");';
	echo 'window.location="users.php";';
	echo '</script>';
}
?>