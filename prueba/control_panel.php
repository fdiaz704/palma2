<?php
session_start();
if (!isset($_SESSION['autenticado'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control</title>
    <link rel="stylesheet" href="./estilo/estilo.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const map = L.map('map').setView([40.345, -3.8248], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Función para determinar el icono según las plazas disponibles
        function getBikeIcon(lockersDisponibles) {
            let iconUrl;

            if (lockersDisponibles === 10) {
                iconUrl = './img/bike-icon0.png';
            } else if (lockersDisponibles >= 7 && lockersDisponibles <= 9) {
                iconUrl = './img/bike-icon25.png';
            } else if (lockersDisponibles >= 4 && lockersDisponibles <= 6) {
                iconUrl = './img/bike-icon50.png';
            } else if (lockersDisponibles >= 1 && lockersDisponibles <= 3) {
                iconUrl = './img/bike-icon75.png';
            } else {
                iconUrl = './img/bike-icon.png';
            }

            return L.icon({
                iconUrl: iconUrl,
                iconSize: [48, 48],
                iconAnchor: [24, 48],
                popupAnchor: [0, -48]
            });
        }

        // Icono para los aforadores
        const aforadorIcon = L.icon({
            iconUrl: './img/aforador.png',
            iconSize: [48, 48],
            iconAnchor: [0, 6],
            popupAnchor: [0, -48]
        });

        // Obtener información de los lockers disponibles (aparcabicis)
        fetch('./obtener_lockers_disponibles.php')
            .then(response => response.json())
            .then(data => {
                data.forEach(locker => {
                    const position = [parseFloat(locker.apbi_latitud), parseFloat(locker.apbi_longitud)];
                    const icon = getBikeIcon(locker.lockers_disponibles); // Determinar icono

                    const marker = L.marker(position, { icon: icon }).addTo(map);

                    const popupContent = `<div>
                        <h2>${locker.apbi_description}</h2>
                        <h2>Lockers Totales: 10</h2>
                        <p><strong>Lockers Disponibles:</strong> ${locker.lockers_disponibles}</p>
                    </div>`;

                    marker.bindPopup(popupContent);
                });
            })
            .catch(error => console.error('Error al obtener los datos de los aparcabicis:', error));

        // Obtener información de los aforadores
        fetch('./obtener_aforadores.php')
            .then(response => response.json())
            .then(data => {
                data.forEach(aforador => {
                    const position = [parseFloat(aforador.latitud), parseFloat(aforador.longitud)];
                    const marker = L.marker(position, { icon: aforadorIcon }).addTo(map);

                    const popupContent = `<div>
                        <h2>Aforador: ${aforador.device_id}</h2>
                        <p><strong>Conteo Total:</strong> ${aforador.count_total}</p>
                    </div>`;

                    marker.bindPopup(popupContent);
                });
            })
            .catch(error => console.error('Error al obtener los datos de los aforadores:', error));
    });
    </script>
    <style>
        #map {
            width: 100%;
            height: 90%;
            z-index: 0; 
        }
        footer {
            background-color: #b01c2e;
            color: white;
            text-align: center;
            padding: 10px 0;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
<?php include 'menu.php'; ?>
    <main>
        <div id="map"></div> 
    </main>
    <?php include 'footer.php'; ?>    
</body>
</html>
