<?php
$descriptorspec = array(
    0 => array("pipe", "r"),  // stdin
    1 => array("pipe", "w"),  // stdout
    2 => array("pipe", "w")   // stderr
);

$process = proc_open('php composer.phar install', $descriptorspec, $pipes, realpath('./'), array());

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
