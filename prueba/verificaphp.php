<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$possible_paths = [
    '/usr/local/bin/php',
    '/usr/bin/php',
    '/bin/php',
    '/usr/local/php/bin/php',
    '/usr/php/bin/php'
];

foreach ($possible_paths as $path) {
    if (file_exists($path)) {
        echo "PHP encontrado en: $path";
        break;
    }
}

if (!isset($path) || !file_exists($path)) {
    echo "PHP no encontrado en las rutas comunes.";
}
?>
