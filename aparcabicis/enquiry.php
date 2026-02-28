<?php

include("parameters.php");

    $query = "SELECT * FROM APARCABICIS";
	$result = filterRecord($query);

    $apbis = array();

        
        while ($row = mysqli_fetch_array($result)) {
    
            $id = $row['apbi_id'];
            $description = $row['apbi_description'];
            $lat = $row['apbi_latitud'];
            $lng = $row['apbi_longitud'];
            $capacity = $row['apbi_capacity'];
            $capcarga = $row['apbi_capcarga'];
            $cargadisp = $row['apbi_cargadisp'];
            $sincapcarga = $row['apbi_sincapcarga'];
            $sincargadisp = $row['apbi_sincargadisp'];
            $address = $row['apbi_address'];
    
    
    
            $apbis[] = array(
                'id' => $id, 'desc' => $description, 'lat' => $lat, 'lng' => $lng,
                'cap' => $capacity, 'cc' => $capcarga, 'ccdisp' => $cargadisp, 'sc' => $sincapcarga,
                'scdisp' => $sincargadisp, 'address' => $address
            );
        }



    //desconectamos la base de datos
    // $close = mysqli_close($result)
    //     or die("Ha sucedido un error inesperado en la desconexion de la base de datos");
    // $json_string = json_encode($cds);
    // file_put_contents($file, $json_string);

    // var_dump($apbis);
    //Creamos el JSON
    echo json_encode($apbis);

    function filterRecord($query)
	{
		include("config.php");
		$filter_result = mysqli_query($mysqli, $query);
		return $filter_result;
	}


    ?>