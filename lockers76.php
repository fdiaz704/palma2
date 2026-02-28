<?php


//include('conexion.php');
//Database login variables
$dbusername = "palma";
$dbpassword = "usrpalmabd99";
$host = "localhost:3306";
$mydb = "palma";

$conn = mysqli_connect($host, $dbusername, $dbpassword, $mydb);
if (!$conn) {
    die("Conexión fallida: " . mysqli_connect_error());
}

$sql = "SELECT pla_status, IFNULL(pla_usuario, 'Sin usuario') as pla_usuario, pla_puerta_st FROM PLAZAS WHERE pla_apbid=6";
//echo "Consulta: " . $sql . "<br>";
$resultado = mysqli_query($conn, $sql);
//echo "Filas afectadas: " . mysqli_affected_rows($conn) . "<br>";

$plazas = array();

while ($fila = mysqli_fetch_assoc($resultado)) {
   // print_r($fila);
    $plaza = array();
    switch($fila['pla_status']) {
        case 0:
            $plaza['estado'] = 'libre';
            break;
        case 1:
            $plaza['estado'] = 'reservada';
            break;
        case 2:
            $plaza['estado'] = 'ocupada';
            break;
        default:
            $plaza['estado'] = '';
    }
    switch($fila['pla_puerta_st']) {
        case 0:
            $plaza['puerta'] = 'cerrada';
            break;
        case 1:
            $plaza['puerta'] = 'abierta';
            break;
        default:
            $plaza['puerta'] = '';
    }
    $plaza['usuario'] = $fila['pla_usuario'];
    $plazas[] = $plaza;
}

$json = json_encode($plazas);

echo $json;
/*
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

    function filterRecord($query, $mysqli)
	{
		//include("config.php");

		$filter_result = mysqli_query($mysqli, $query);
		
		

		return $filter_result;

	}*/

    ?>
