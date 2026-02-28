<?php require_once './modelo/Database.php';

$conn = Database::getConnection();

date_default_timezone_set('Europe/Madrid');
$current_time = date("H:i:s");

$urls = [
    1 => "http://10.8.0.19/cgi-bin/io_state?username=R3recymed&password=R3recymed&pin=dio0&state=",
    2 => "http://10.8.0.20/cgi-bin/io_state?username=R3recymed&password=R3recymed&pin=dio0&state=",
    3 => "http://10.8.0.21/cgi-bin/io_state?username=R3recymed&password=R3recymed&pin=dio0&state=",
    4 => "http://10.8.0.22/cgi-bin/io_state?username=R3recymed&password=R3recymed&pin=dio0&state=",
    5 => "http://10.8.0.23/cgi-bin/io_state?username=R3recymed&password=R3recymed&pin=dio0&state=",
];

function enviarSolicitudCurl($url) {
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Tiempo máximo para la respuesta
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5); // Tiempo máximo para la conexión

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        $error_message = curl_error($ch);
        curl_close($ch);
        throw new Exception("Error cURL: $error_message");
    }

    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code >= 400) {
        throw new Exception("Error HTTP: $http_code");
    }

    return $response;
}

foreach ($conn->query("SELECT apbi_id, Ileds, Fleds FROM APARCABICIS") as $aparcabici) {
    $apbi_id = $aparcabici['apbi_id'];
    $Ileds = $aparcabici['Ileds'];
    $Fleds = $aparcabici['Fleds'];
    echo "Evaluando aparcabicis $apbi_id...\n";
    echo "Hora actual: $current_time | Hora Ileds: $Ileds | Hora Fleds: $Fleds\n";

    if (!isset($urls[$apbi_id])) {
        echo "No se encontró URL para aparcabicis $apbi_id.\n";
        continue;
    }

    $current_time_ts = strtotime($current_time);
    $Ileds_ts = strtotime($Ileds);
    $Fleds_ts = strtotime($Fleds);

    try {
        if ($Ileds_ts <= $current_time_ts && $current_time_ts < $Fleds_ts) {
            $url = $urls[$apbi_id] . "on";
            $response = enviarSolicitudCurl($url);
            echo "LEDs encendidos para aparcabicis $apbi_id. Respuesta: $response\n";
        } elseif ($current_time_ts >= $Fleds_ts) {
            $url = $urls[$apbi_id] . "off";
            $response = enviarSolicitudCurl($url);
            echo "LEDs apagados para aparcabicis $apbi_id. Respuesta: $response\n";
        }
    } catch (Exception $e) {
        echo "Error al procesar aparcabicis $apbi_id: " . $e->getMessage() . "\n";
    }
}
?>