<?php
$url = 'https://palma.r3smartcityvmp.com/api/apertura_admin/open_locker.php';
$data = array(
    'APIkey' => 'W7jy2WmGxf7HjAuphETe554xkxvGo6WsXMBoS8WDli',
    'UsrAPI' => 'control',
    'IDlocker' => '071',
    'IDspace' => '1'
);
$options = array(
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query($data),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => false
);
$curl = curl_init($url);
curl_setopt_array($curl, $options);
$response = curl_exec($curl);
curl_close($curl);
echo $response;
?>