<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: index.php");
}

$nombre = $_SESSION['nombre'];
$tipo_usuario = $_SESSION['tipo_usuario'];


?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Sistema Web</title>
    <link href="css/styles.css" rel="stylesheet" />
    <link href="css/prueba.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
    
    <meta charset="UTF-8">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const map = L.map('map').setView([39.5696, 2.6502], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        function getBikeIcon(lockersDisponibles) {
            let iconUrl;
            if (lockersDisponibles === 10) {
                iconUrl = './assets/img/bike-icon0.png';
            } else if (lockersDisponibles >= 7) {
                iconUrl = './assets/img/bike-icon25.png';
            } else if (lockersDisponibles >= 4) {
                iconUrl = './assets/img/bike-icon50.png';
            } else if (lockersDisponibles >= 1) {
                iconUrl = './assets/img/bike-icon75.png';
            } else {
                iconUrl = './assets/img/bike-icon.png';
            }
            return L.icon({
                iconUrl: iconUrl,
                iconSize: [48, 48],
                iconAnchor: [24, 48],
                popupAnchor: [0, -48]
            });
        }

        fetch('./obtener_lockers_disponibles.php')
            .then(response => response.json())
            .then(data => {
                data.forEach(locker => {
                    const position = [parseFloat(locker.latitud), parseFloat(locker.longitud)];
                    const icon = getBikeIcon(locker.lockers_disponibles);
                    const marker = L.marker(position, { icon: icon }).addTo(map);
                    const popupContent = `<div>
                        <h2>${locker.descripcion}</h2>
                        <p><strong>Lockers Disponibles:</strong> ${locker.lockers_disponibles}</p>
                    </div>`;
                    marker.bindPopup(popupContent);
                });
            })
            .catch(error => console.error('Error al obtener datos de lockers:', error));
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

<body class="sb-nav-fixed">
    <?php include('menu.php'); ?>
  <!--  <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand" href="principal.php">WEB DE CONTROL</a><button class="btn btn-link btn-sm order-1 order-lg-0" id="sidebarToggle" href="#"><i class="fas fa-bars"></i></button><!-- Navbar Search-->
        <!--<form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-3 my-2 my-md-0">
                <div class="input-group">
				<input class="form-control" type="text" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2" />
				<div class="input-group-append">
				<button class="btn btn-primary" type="button"><i class="fas fa-search"></i></button>
				</div>
                </div>
			</form>-->
        <!-- Navbar-->
       <!-- <ul class="navbar-nav ml-auto mr-0 mr-md-3 my-2 my-md-0">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="userDropdown" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?php echo $nombre; ?><i class="fas fa-user fa-fw"></i></a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="#">Configuración</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="logout.php">Salir</a>
                </div>
            </li>
        </ul>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link" href="principal.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Principal
                        </a>

                        <?php if ($tipo_usuario == 1) { ?>

                            <div class="sb-sidenav-menu-heading">Consultas</div>
                            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Aparcabicis
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav"><a class="nav-link" href="aparcabicis1.php">Hangar 1</a><a class="nav-link" href="aparcabicis2.php">Hangar 2</a><a class="nav-link" href="aparcabicis3.php">Hangar 3</a><a class="nav-link" href="aparcabicis4.php">Hangar 4</a><a class="nav-link" href="aparcabicis5.php">Hangar 5</a><a class="nav-link" href="aparcabicis6.php">Hangar 6</a></nav>
                            </div>
                            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLayouts2" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-user fa-fw"></i></div>
                                Usuarios
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts2" aria-labelledby="headingOne" data-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav"><a class="nav-link" href="aparcabicis1.php">Usuarios</a><a class="nav-link" href="aparcabicis1.php">Alta Usuario</a><a class="nav-link" href="aparcabicis1.php">Baja Usuario</a></nav>
                            </div>
                            
                            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                                <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                Mantenimiento
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            
                            <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">Predictivo
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingOne" data-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav"><a class="nav-link" href="login.html">Horas de uso</a><a class="nav-link" href="register.html">Frecuencia de uso</a></nav>
                                    </div>
                                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#pagesCollapseError" aria-expanded="false" aria-controls="pagesCollapseError">Correctivo
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseError" aria-labelledby="headingOne" data-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav"><a class="nav-link" href="401.html">Avisos pendientes</a><a class="nav-link" href="404.html">Intervenciones</a><a class="nav-link" href="500.html">Histórico Intervenciones</a></nav>
                                    </div>
                                </nav>
                            </div>

                        <?php } ?>

                        <div class="sb-sidenav-menu-heading">Otros</div>
                        <a class="nav-link" href="charts.html">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                            Gráficos
                        </a><a class="nav-link" href="tabla.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                            Tablas de uso
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    Start Bootstrap
                </div> 
            </nav>-->
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid">
                    <h1 class="mt-1"><img src="./assets/img/iportada.png" alt="" srcset=""></h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active"></li>
                    </ol>
                    <div class="row">
                        <div class="col-xl-3 col-md-6">
                            <div class="card card1 text-white mb-4">
                                <div class="card-body">Localización de los Hangares</div>
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    <a class="small text-white stretched-link" href="./aparcabicis/home.php">Ver mapa</a>
                                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card card2 text-white mb-4">
                                <div class="card-body">Estadísticas</div>
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    <a class="small text-white stretched-link" href="#">Ver</a>
                                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card card3 text-white mb-4">
                                <div class="card-body">Usuarios</div>
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    <a class="small text-white stretched-link" href="#">Ver</a>
                                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card card4 text-white mb-4">
                                <div class="card-body">Avisos</div>
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    <a class="small text-white stretched-link" href="#">Ver</a>
                                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card mb-4">
                                <div class="card-header"><i class="fas fa-chart-area mr-1"></i>Temperatura del sistema</div>
                                <div class="card-body"><canvas id="tempgraf" width="100%" height="40"></canvas></div>
                                <script>
                                    $(document).ready(function() {
                                        showGraph();
                                    });

                                    function showGraph() {
                                        {
                                            $.post("data.php",
                                                function(data) {
                                                    console.log(data);
                                                    var temp = [];
                                                    var time = [];

                                                    for (var i in data) {
                                                        temp.push(data[i].temp);
                                                        time.push(data[i].time);
                                                    }
                                                    temp.reverse();
                                                    time.reverse();

                                                    var chartdata = {
                                                        labels: time,
                                                        datasets: [{
                                                            label: "Grados",
                                                            lineTension: 0.3,
                                                            backgroundColor: "rgba(152,37,76,0.2)",
                                                            borderColor: "rgba(152,37,76,1)",
                                                            pointRadius: 5,
                                                            pointBackgroundColor: "rgba(152,37,76,1)",
                                                            pointBorderColor: "rgba(152,37,76,0.8)",
                                                            pointHoverRadius: 5,
                                                            pointHoverBackgroundColor: "rgba(152,37,76,1)",
                                                            pointHitRadius: 50,
                                                            pointBorderWidth: 2,
                                                            data: temp,
                                                            
                                                        }],
                                                        options: {
                                                            scales: {
                                                                xAxes: [{
                                                                    time: {
                                                                        displayFormats: {
                                                                            quarter: 'h:mm:ss'
                                                                        }
                                                                    },
                                                                    gridLines: {
                                                                        display: false
                                                                    },
                                                                    ticks: {
                                                                        maxTicksLimit: 50
                                                                    }
                                                                }],
                                                                yAxes: [{
                                                                    ticks: {
                                                                        min: 0,
                                                                        max: 50,
                                                                        maxTicksLimit: 50
                                                                    },
                                                                    gridLines: {
                                                                        color: "rgba(0, 0, 0, .125)",
                                                                    }
                                                                }],
                                                            },
                                                            legend: {
                                                                display: false
                                                            }
                                                        }

                                                    };

                                                    var graphTarget = $("#tempgraf");

                                                    var barGraph = new Chart(graphTarget, {
                                                        type: 'line',
                                                        data: chartdata
                                                    });
                                                });
                                        }
                                    }
                                </script>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="card mb-4">
                                <div class="card-header"><i class="fas fa-chart-bar mr-1"></i>Actividad mensual</div>
                                <div class="card-body"><canvas id="myBarChart" width="100%" height="40"></canvas></div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4">
                    <div id="map"></div>
                    </div>
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; SMAP</div>
                        <div>
                            <!-- <a href="#">Privacy Policy</a>
                            &middot;
                            <a href="#">Terms &amp; Conditions</a> -->
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/datatables-demo.js"></script>
</body>

</html>