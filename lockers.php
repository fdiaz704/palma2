<?php
//include('conexion.php');
//Database login variables
$dbusername = "albacete";
$dbpassword = "H#08rpi9";
$host = "albacete.r3smartcityvmp.com:3306";
$mydb = "qabx834";
//Connect to database
$mysqli = new mysqli ($host, $dbusername, $dbpassword);
if($mysqli)
{
}
else
{
    echo "Connection error";
}
mysqli_select_db($mysqli,$mydb) or die
("Database selection error");




$query = "SELECT pla_status, pla_usuario, pla_puerta_st FROM PLAZAS WHERE pla_apbid=524";
$result = filterRecord($query);

$apbis = array();

    
    while ($row = mysqli_fetch_array($result)) {

        $status = $row['pla_status'];
        $usuario = $row['pla_usuario'];
        $puerta = $row['pla_puerta_st'];
       



        $apbis[] = array(
            'status' => $status, 'usuario' => $usuario, 'puerta' => $puerta
        );
    }

    echo json_encode($apbis);

    function filterRecord($query)
	{
		include("config.php");
		$filter_result = mysqli_query($mysqli, $query);
		return $filter_result;
	}

?>