<?php

// Credentials were taken to a csv file
// Fecha: 18/08/2022
// Autor: Quico (quico@r3recymed.com)

// Con la apertura favorable del fichero csv, se efectúa la carga del arreglo con las credenciales 
// de acceso a la base de datos

if(($fp = fopen("http://palma.r3smartcityvmp.com/webcontrol/aparcabicis/parameters.csv", "r")) !== FALSE) 
{
    $credentials = fgetcsv($fp);
}

// Se cierra credentils.csv

fclose($fp);

// Se definen las constantes a ser utilizadas para crear el objeto PDO

define('DB_HOST',$credentials[0]);
define('DB_NAME',$credentials[1]);
define('DB_USER',$credentials[2]);
define('DB_PASS',$credentials[3]);
define('DB_CITY',$credentials[4]);
define('DB_LNG',$credentials[5]);
define('DB_LAT',$credentials[6]);
define('DB_REF',$credentials[7]);
define('DB_DIAS',$credentials[8]);
