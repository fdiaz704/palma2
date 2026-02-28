<?php
session_start();
if (!isset($_SESSION['autenticado'])) {
    header("Location: index.php");
    exit();
}

require_once './modelo/Aparcabicis.php';
$aparcabicisObj = new Aparcabicis();
$id = 5; // ID de aparcabicis correspondiente
$aparcabicis = $aparcabicisObj->obtenerAparcabicis($id);
if (!$aparcabicis) {
    die("Error al obtener los datos del aparcabicis.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar_datos'])) {
    $Ileds = $_POST['Ileds'];
    $Fleds = $_POST['Fleds'];
    $description = $_POST['apbi_description'];
    $address = $_POST['apbi_address'];

    if (!$aparcabicisObj->actualizarDatos($id, $Ileds, $Fleds, $description, $address)) {
        die("Error al actualizar los datos del aparcabicis.");
    }
    header("Location: aparcabicis5.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aparcabicis 5</title>
    <link rel="stylesheet" href="./estilo/estilo.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
       let apiKey = 'ddb51765370a376348441a60a3247f70'; 

       function actualizarDatosPlaza(pla_apbid, pla_id) {
    
    fetch(`./obtener_plazas.php?apbid=${pla_apbid}`)
        .then(response => response.json())
        .then(data => {
            const plaza = data.find(p => p.pla_id === pla_id);
            if (plaza) {
                const plazaElement = document.querySelector(`.plaza[data-pla-id="${pla_id}"]`);
                if (plazaElement) {
                    
                    plazaElement.querySelector('.update-time').textContent = `Última actualización: ${plaza.pla_updatetime}`;
                    plazaElement.querySelector('.status').textContent = `Estatus: ${plaza.pla_status == 0 ? 'Disponible' : plaza.pla_status == 1 ? 'Reservada' : 'Ocupada'}`;
                    plazaElement.querySelector('.usuario').textContent = `Usuario: ${plaza.pla_usuario || 'N/A'}`;
                    plazaElement.querySelector('.puerta').textContent = `Puerta: ${plaza.pla_puerta_st == 0 ? 'Cerrada' : 'Abierta'}`;
                    plazaElement.querySelector('.vencimiento').textContent = `Vencimiento de reserva: ${plaza.pla_vctoreserv}`;

                    // Actualizar las clases icono
                    const iconElement = plazaElement.querySelector('.icon i');
                    const statusClass = plaza.pla_status == 0 ? 'disponible' : (plaza.pla_status == 1 ? 'reservada' : 'ocupada');
                    const newIconClass = plaza.pla_status == 0 ? 'fas fa-check-circle' : (plaza.pla_status == 1 ? 'fas fa-clock' : 'fas fa-times-circle');

                    // quitar clases
                    iconElement.className = newIconClass;

                    // Actualizar  clase del contenedor 
                    plazaElement.classList.remove('disponible', 'reservada', 'ocupada');
                    plazaElement.classList.add(statusClass);
                }
            }
        })
        .catch(error => console.error('Error al actualizar los datos de la plaza:', error));
}


       function abrirLocker(pla_apbid, pla_id) {
           const url = 'https://alcorcon.r3smartcityvmp.com/api/apertura_admin/open_locker.php';
           const data = {
               APIkey: apiKey,
               UsrAPI: 'AdminR3recymed',
               IDlocker: pla_apbid,
               IDspace: pla_id
           };

           fetch(url, {
               method: 'POST',
               headers: {
                   'Content-Type': 'application/json'
               },
               body: JSON.stringify(data)
           })
           .then(response => response.json())
           .then(result => {
               if (result.status === 'ok') {
                   alert('Locker abierto correctamente');
                   // Actualiza los datos de la plaza después de abrir el locker
                   actualizarDatosPlaza(pla_apbid, pla_id);
               } else {
                   alert('Error al abrir el locker: ' + result.error_msg);
               }
           })
           .catch(error => {
               console.error('Error al abrir el locker:', error);
               alert('Error al abrir el locker: ' + error.message);
           });
       }

       function bloquearLocker(pla_apbid, pla_id) {
           const url = 'https://alcorcon.r3smartcityvmp.com/api/block_admin/block_locker.php';
           const data = {
               APIkey: apiKey,
               UsrAPI: 'AdminR3recymed',
               IDlocker: pla_apbid,
               IDspace: pla_id
           };

           fetch(url, {
               method: 'POST',
               headers: {
                   'Content-Type': 'application/json'
               },
               body: JSON.stringify(data)
           })
           .then(response => response.json())
           .then(result => {
               if (result.status === 'ok') {
                   alert('Locker bloqueado correctamente');
                   // Actualiza los datos de la plaza después de bloquear el locker
                   actualizarDatosPlaza(pla_apbid, pla_id);
               } else {
                   alert('Error al bloquear el locker: ' + result.error_msg);
               }
           })
           .catch(error => {
               console.error('Error al bloquear el locker:', error);
               alert('Error al bloquear el locker: ' + error.message);
           });
       }

       function cerrarSesion(pla_apbid, pla_id) {
           const url = 'https://alcorcon.r3smartcityvmp.com/api/end_sesion_admin/end_sesion.php';
           const data = {
               APIkey: apiKey,
               UsrAPI: 'AdminR3recymed',
               IDlocker: pla_apbid,
               IDspace: pla_id
           };

           fetch(url, {
               method: 'POST',
               headers: {
                   'Content-Type': 'application/json'
               },
               body: JSON.stringify(data)
           })
           .then(response => response.json())
           .then(result => {
               if (result.status === 'ok') {
                   alert('Sesión cerrada correctamente');
                   // Actualiza los datos de la plaza después de cerrar la sesión
                   actualizarDatosPlaza(pla_apbid, pla_id);
               } else {
                   alert('Error al cerrar la sesión: ' + result.error_msg);
               }
           })
           .catch(error => {
               console.error('Error al cerrar la sesión:', error);
               alert('Error al cerrar la sesión: ' + error.message);
           });
       }

       $(document).ready(function () {
           const apbid = 5;
           
           fetch(`./obtener_plazas.php?apbid=${apbid}`)
               .then(response => response.json())
               .then(data => {
                   data.forEach(plaza => {
                       const statusClass = plaza.pla_status == 0 ? 'disponible' : (plaza.pla_status == 1 ? 'reservada' : 'ocupada');
                       const puertaStatus = plaza.pla_puerta_st == 0 ? 'Cerrada' : 'Abierta';
                       const iconClass = plaza.pla_status == 0 ? 'fas fa-check-circle' : (plaza.pla_status == 1 ? 'fas fa-clock' : 'fas fa-times-circle');
                       
                       const plazaHTML = `
                                <div class="plaza ${statusClass}" data-pla-id="${plaza.pla_id}">
                                    <div class="icon"><i class="${iconClass}"></i></div>
                                    <h3>Plaza ${plaza.pla_id}</h3>
                                    <p class="update-time"><strong>Última actualización:</strong> ${plaza.pla_updatetime}</p>
                                    <p class="status"><strong>Estatus:</strong> ${statusClass.charAt(0).toUpperCase() + statusClass.slice(1)}</p>
                                    <p class="usuario"><strong>Usuario:</strong> ${plaza.pla_usuario ? plaza.pla_usuario : 'N/A'}</p>
                                    <p class="puerta"><strong>Puerta:</strong> ${puertaStatus}</p>
                                    <p class="vencimiento"><strong>Vencimiento de reserva:</strong> ${plaza.pla_vctoreserv}</p>
                                    <form method="post" action="">
                                        <input type="hidden" name="pla_apbid" value="${plaza.pla_apbid}">
                                        <input type="hidden" name="pla_id" value="${plaza.pla_id}">
                                        <input type="hidden" name="IDusrAPP" value="${plaza.IDusrAPP}">
                                        
                                        <button type="button" onclick="abrirLocker(${plaza.pla_apbid}, ${plaza.pla_id})" class="btn">Abrir Puerta</button>
                                        
                                        <button type="button" onclick="bloquearLocker(${plaza.pla_apbid}, ${plaza.pla_id})" class="btn">Bloquear Locker</button>
                                        
                                        <button type="button" onclick="cerrarSesion(${plaza.pla_apbid}, ${plaza.pla_id})" class="btn-logout">Cerrar Sesión</button>
                                    </form>
                                </div>`;
                            $('#plazas-container').append(plazaHTML);
                   });
               })
               .catch(error => {
                   console.error('Error al obtener los datos:', error);
                   alert('Error al obtener los datos: ' + error.message);
               });
       });
    </script>
    <style>
        body {
            background-color: #e0f7fa;
        }

        .plaza {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 16px;
            margin: 15px;
            flex: 1 0 21%;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .plaza .icon {
            font-size: 50px;
            margin-bottom: 10px;
        }

        .disponible .icon {
            color: #28a745;
        }

        .reservada .icon {
            color: #ffc107;
        }

        .ocupada .icon {
            color: #dc3545;
        }

        .plaza h3 {
            font-family: 'Oswald', sans-serif;
            color: #343a40;
            margin: 10px 0;
        }

        #plazas-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            padding: 20px;
        }

       
.btn, .btn-logout {
    width: 100%; 
    padding: 10px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    font-family: 'Oswald', sans-serif;
}


.btn {
    background-color: #28a745; 
    color: #fff;
    border: none;
    margin:3px;
}


.btn:hover {
    background-color: #218838; 
}


.btn-logout {
    background-color: #ffffff; 
    color: #b01c2e; 
    border: 1px solid #b01c2e; 
}


.btn-logout:hover {
    background-color: #b01c2e; 
    color: #ffffff; /
    border: 1px solid #ffffff; 
}
        

        

        

        

        .ancho {
            width: 100%; 
        }
    </style>
</head>
<body>
<?php include 'menu.php'; ?>
<main>
<h1><?php echo htmlspecialchars($aparcabicis['apbi_description']); ?></h1>
    <form method="post" action="">
        <div class="input-group">
            <label for="Ileds">Hora de inicio LEDs</label>
            <input type="time" id="Ileds" name="Ileds" value="<?php echo htmlspecialchars($aparcabicis['Ileds']); ?>" required>
        </div>
        <div class="input-group">
            <label for="Fleds">Hora de apagado LEDs</label>
            <input type="time" id="Fleds" name="Fleds" value="<?php echo htmlspecialchars($aparcabicis['Fleds']); ?>" required>
        </div>
        <div class="input-group">
            <label for="apbi_description">Descripción</label>
            <input type="text" id="apbi_description" name="apbi_description" value="<?php echo htmlspecialchars($aparcabicis['apbi_description']); ?>" required>
        </div>
        <div class="input-group">
            <label for="apbi_address">Dirección</label>
            <input type="text" id="apbi_address" name="apbi_address" value="<?php echo htmlspecialchars($aparcabicis['apbi_address']); ?>" required>
        </div>
        <button type="submit" name="actualizar_datos" class="btn">Actualizar Datos</button>
    </form>


    <div id="plazas-container">
        <!-- Las plazas  aquí -->
    </div>
</main>
<?php include 'footer.php'; ?>
</body>
</html>
