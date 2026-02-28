<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ruta completa al binario de PHP
$php_path = '/usr/bin/php';

// Descargar Composer si no está presente
if (!file_exists('composer.phar')) {
    file_put_contents('composer.phar', file_get_contents('https://getcomposer.org/composer.phar'));
}

$descriptorspec = array(
    0 => array("pipe", "r"),  // stdin
    1 => array("pipe", "w"),  // stdout
    2 => array("pipe", "w")   // stderr
);

// Ejecutar Composer para instalar dependencias
$process = proc_open("$php_path composer.phar install", $descriptorspec, $pipes, realpath('./'), array());

if (is_resource($process)) {
    // Cerramos stdin
    fclose($pipes[0]);

    // Recogemos stdout y stderr
    $output = stream_get_contents($pipes[1]);
    $errorOutput = stream_get_contents($pipes[2]);

    fclose($pipes[1]);
    fclose($pipes[2]);

    // Cerramos el proceso y recogemos el status
    $return_value = proc_close($process);

    echo "Salida:<br><pre>$output</pre>";
    echo "Errores:<br><pre>$errorOutput</pre>";
}
?>
