<?php

include("session.php");


?>

<!DOCTYPE html>
<html>

<head>
  <!-- HACK Verificar ancho de la pantalla -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1, minimum-scale=1">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.6.0/dist/leaflet.css" integrity="sha512-xwE/Az9zrjBIphAcBb3F6JVqxf46+CDLwfLMHloNu6KEQCAWi6HcDUbeOfBIptF7tcCzusKFjFw2yuvEpDL9wQ==" crossorigin="" />
  <script src="https://unpkg.com/leaflet@1.6.0/dist/leaflet.js" integrity="sha512-gZwIG9x3wUXg2hdXF6+rVkLF/0Vi9U8D2Ntg4Ga5I5BZpVkVxlJWbSQtXPSiUTtC0TjtGOmxa1AJPuV0CPthew==" crossorigin=""></script>
  <!-- jQuery library -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

  <!-- Popper JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <link rel="stylesheet" type="text/css" href="css/mystyle.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <style>
    .vertical-center {
      margin: 0;
      position: absolute;
      top: 90%;
      left: 40%;
      /* -ms-transform: translateY(-50%);
  transform: translateY(-50%); */
    }

    #mapid {
      height: 900px;
      width: 100%;
      margin-top: 0px;
      /*margin-right: 2%;*/

      padding: 0px;
    }

    #zoom-home-boton {
      position: absolute;
      top: 80px;
      left: 11px;
      width: 8px;
      height: 8px;
      padding: 14px;
      background: url('./images/flecha-izquierda.png');
      background-position: center;
      background-size: contain;
      background-color: white;
      z-index: 10000;
      cursor: pointer;
    }
  </style>
</head>

<body>
  <?php
  $hoy = getdate();
  $horaActual = $hoy["hours"];
  $valueToSearh = 1;
  // 	$query = "SELECT * FROM APARCABICIS";
  // 	$result = filterRecord($query);
  //   $row = mysqli_fetch_array($result);

  //   function filterRecord($query)
  // {
  // 	include("config.php");
  // 	$filter_result = mysqli_query($mysqli, $query);
  // 	return $filter_result;
  // }
  ?>

  <!-- <div class="icon-bar">
    <a class="logo" href=""><img src="./images/icono bici 1.png"></a>
    <a class="active" href="home.php"><i class="fa fa-home"></i></a>
    <a href="users.php"><i class="fa fa-bicycle"></i></a>
    <a href="registration.php"><i class="fa fa-plus"></i></a>
    <a href="toexcel.php" target="_blank"><i class="fa fa-print"></i></a>
    <a href="print_all.php" target="_blank"><i class="fa fa-print"></i></a>
    <a href="logout.php"><i class="fa fa-power-off" style="color:red;"></i></a>
  </div>
 -->



  <!-- <div style='background: lightblue url("images/urbasagunt.jpg") no-repeat fixed center center; background-size: contain; width: 100vw; height: 100vh'>
</div> -->
  <div id="mapid">
    <a href="../principal.php"><button id="zoom-home-boton"></button></a>

  </div>
  <div class="vertical-center">
    <font size="+2"><b>R3smartcity</b></font>
    <font>Derechos Reservados 2022</font>
  </div>

  <script>
    var apbicis = new Array();

    xmlhttp = new XMLHttpRequest();

    // Lectura del estado del request con ajax

    xmlhttp.onreadystatechange = function() {
      if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
        // Convierte codigo JASON a array
        console.log(xmlhttp);
        apbicis = JSON.parse(xmlhttp.responseText);
        var vmpIcon = L.icon({
          iconUrl: './images/icono bici.png',
          iconSize: [80, 26],
          iconAnchor: [25, 25],
          popupAnchor: [3, -15]
        });
        var mymap = L.map('mapid').setView([<?php echo DB_LNG; ?>, <?php echo DB_LAT; ?>], 14);

        L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token={accessToken}', {
          //COMM attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/"></a> contributors, <a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
          attribution: '&copy <span class="texto">R3smartcity</span>',
          maxZoom: 18,
          id: 'mapbox/streets-v11',
          accessToken: 'pk.eyJ1Ijoiam9jb2ppIiwiYSI6ImNra2RxZWY3ZDB6ZHYydm8waDZkeTl5bXEifQ.EXTwCMZe5fUjHzNBwMxr9A'
        }).addTo(mymap);


        // var mymap = L.map('mapid').setView([38.99793, -1.85292], 16);
        console.log(apbicis.length);

        if (apbicis.length > 0) {

          for (var i = 0; i < apbicis.length; i++) {

            marker = new L.marker([apbicis[i]['lat'], apbicis[i]['lng']], {
              icon: vmpIcon
            }).addTo(mymap).bindPopup("<h2 style='textalign:center;'>" + apbicis[i]['desc'] + "</h2>" +
              "<span class='texto'>Nro. de plazas :" + apbicis[i]['cap'] + "</span> </br>" +
              "<table> <tr>" +
              "<th colspan=4>Carga Eléctrica</th> </tr>" +
              "<tr>" +
              "<td>Con</td> <td>Disponibles</td> <td>Sin</td> <td>Disponibles</td> </tr>" +
              "<tr> <td>" + apbicis[i]['cc'] + "</td>" +
              "<td>" + apbicis[i]['ccdisp'] + "</td>" +
              "<td>" + apbicis[i]['sc'] + "</td>" +
              "<td>" + apbicis[i]['scdisp'] + "</td>" +
              "</tr> </table>" +
              "<a href='../ejemplo.php'>ver</a>");
            // "<a href='selected.php?apcbi=" + apbicis[i]['desc'] + "&apcid=" + apbicis[i]['id'] + "'>ver</a>");

            marker.bindTooltip(apbicis[i]['desc'] + "<br>" + apbicis[i]['address'], {
              direction: 'bottom'
            }).openTooltip();

          }

        }

      }
    };

    //Apertura y envío de request del archivo con ajax

    xmlhttp.open("GET", "enquiry.php", true);
    xmlhttp.send();
  </script>
  <!-- <script>
        </script> -->
</body>

</html>