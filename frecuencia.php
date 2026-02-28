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
    <!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>

<!-- Chart.js registerables -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.register.min.js"></script>

<!-- Chart.js adapter-date-fns -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns@3.0.0/dist/chartjs-adapter-date-fns.min.js"></script>
    
</head>

<body class="sb-nav-fixed">

    <!--<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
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
                                        <nav class="sb-sidenav-menu-nested nav"><a class="nav-link" href="login.html">Login</a><a class="nav-link" href="register.html">Register</a><a class="nav-link" href="password.html">Forgot Password</a></nav>
                                    </div>
                                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#pagesCollapseError" aria-expanded="false" aria-controls="pagesCollapseError">Correctivo
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseError" aria-labelledby="headingOne" data-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav"><a class="nav-link" href="401.html">401 Page</a><a class="nav-link" href="404.html">404 Page</a><a class="nav-link" href="500.html">500 Page</a></nav>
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
            <?php include('menu.php'); ?>
        </div>

        <?php
// Establecer la conexión a la base de datos
$servername = "localhost";
$username = "palma";
$password = "usrpalmabd99";
$dbname = "palma";
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Inicializar el array de resultados
$abiertos_por_locker = array();

// Iterar por los valores de id_locker del 1 al 16
for ($i = 1; $i <= 16; $i++) {
    // Realizar la consulta para contar los valores de "sensor de puerta abierta" para el id_locker actual
    $sql = "SELECT COUNT(*) AS count
            FROM DATALOG
            WHERE id_space='71' AND id_locker = $i AND Accion = 'Sensor de puerta abierto'";
    $result = $conn->query($sql);

    // Obtener el resultado como un array asociativo
    $row = $result->fetch_assoc();
    // Guardar el valor en el array de resultados
    $abiertos_por_locker[$i-1] = $row["count"];
}

// Inicializar el array de resultados
$abiertos_por_locker2 = array();

// Iterar por los valores de id_locker del 1 al 16
for ($i = 1; $i <= 16; $i++) {
    // Realizar la consulta para contar los valores de "sensor de puerta abierta" para el id_locker actual
    $sql2 = "SELECT COUNT(*) AS count
            FROM DATALOG
            WHERE id_space='72' AND id_locker = $i AND Accion = 'Sensor de puerta abierto'";
    $result2 = $conn->query($sql2);

    // Obtener el resultado como un array asociativo
    $row2 = $result2->fetch_assoc();
    // Guardar el valor en el array de resultados
    $abiertos_por_locker2[$i-1] = $row2["count"];
}

// Inicializar el array de resultados
$abiertos_por_locker3 = array();

// Iterar por los valores de id_locker del 1 al 16
for ($i = 1; $i <= 16; $i++) {
    // Realizar la consulta para contar los valores de "sensor de puerta abierta" para el id_locker actual
    $sql3 = "SELECT COUNT(*) AS count
            FROM DATALOG
            WHERE id_space='73' AND id_locker = $i AND Accion = 'Sensor de puerta abierto'";
    $result3 = $conn->query($sql3);

    // Obtener el resultado como un array asociativo
    $row3 = $result3->fetch_assoc();
    // Guardar el valor en el array de resultados
    $abiertos_por_locker3[$i-1] = $row3["count"];
}


// Inicializar el array de resultados
$abiertos_por_locker4 = array();

// Iterar por los valores de id_locker del 1 al 16
for ($i = 1; $i <= 16; $i++) {
    // Realizar la consulta para contar los valores de "sensor de puerta abierta" para el id_locker actual
    $sql4 = "SELECT COUNT(*) AS count
            FROM DATALOG
            WHERE id_space='74' AND id_locker = $i AND Accion = 'Sensor de puerta abierto'";
    $result4 = $conn->query($sql4);

    // Obtener el resultado como un array asociativo
    $row4 = $result4->fetch_assoc();
    // Guardar el valor en el array de resultados
    $abiertos_por_locker4[$i-1] = $row4["count"];
}


// Inicializar el array de resultados
$abiertos_por_locker5 = array();

// Iterar por los valores de id_locker del 1 al 16
for ($i = 1; $i <= 16; $i++) {
    // Realizar la consulta para contar los valores de "sensor de puerta abierta" para el id_locker actual
    $sql5 = "SELECT COUNT(*) AS count
            FROM DATALOG
            WHERE id_space='75' AND id_locker = $i AND Accion = 'Sensor de puerta abierto'";
    $result5 = $conn->query($sql5);

    // Obtener el resultado como un array asociativo
    $row5 = $result5->fetch_assoc();
    // Guardar el valor en el array de resultados
    $abiertos_por_locker5[$i-1] = $row5["count"];
}

// Inicializar el array de resultados
$abiertos_por_locker6 = array();

// Iterar por los valores de id_locker del 1 al 16
for ($i = 1; $i <= 16; $i++) {
    // Realizar la consulta para contar los valores de "sensor de puerta abierta" para el id_locker actual
    $sql6 = "SELECT COUNT(*) AS count
            FROM DATALOG
            WHERE id_space='76' AND id_locker = $i AND Accion = 'Sensor de puerta abierto'";
    $result6 = $conn->query($sql6);

    // Obtener el resultado como un array asociativo
    $row6 = $result6->fetch_assoc();
    // Guardar el valor en el array de resultados
    $abiertos_por_locker6[$i-1] = $row6["count"];
}



// Cerrar la conexión
$conn->close();

?>




        
        <div id="layoutSidenav_content">
<div class="ml-2"> <h2 class="text-center display-4">Control aperturas totales totales</h2>

<table class="table table-dark table-striped">
    <thead>
      <tr>
        <th class="text-center">Hangar</th>
        <th class="text-center">Locker 1</th>
        <th class="text-center">Locker 2</th>
        <th class="text-center">Locker 3</th>
        <th class="text-center">Locker 4</th>
        <th class="text-center">Locker 5</th>
        <th class="text-center">Locker 6</th>
        <th class="text-center">Locker 7</th>
        <th class="text-center">Locker 8</th>
        <th class="text-center">Locker 9</th>
        <th class="text-center">Locker 10</th>
        <th class="text-center">Locker 11</th>
        <th class="text-center">Locker 12</th>
        <th class="text-center">Locker 13</th>
        <th class="text-center">Locker 14</th>
        <th class="text-center">Locker 15</th>
        <th class="text-center">Locker 16</th>
       
      </tr>
    </thead>
    <tbody>
      <tr>
        <td class="text-center">Hangar 1</td>
        <td class="text-center"><?php echo $abiertos_por_locker[0];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker[1];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker[2];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker[3];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker[4];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker[5];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker[6];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker[7];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker[8];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker[9];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker[10];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker[11];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker[12];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker[13];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker[14];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker[15];?></td>
        
      </tr>
      <tr>
      <td class="text-center">Hangar 2</td>
        <td class="text-center"><?php echo $abiertos_por_locker2[0];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker2[1];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker2[2];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker2[3];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker2[4];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker2[5];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker2[6];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker2[7];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker2[8];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker2[9];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker2[10];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker2[11];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker2[12];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker2[13];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker2[14];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker2[15];?></td>
      </tr>
      <tr>
      <td class="text-center">Hangar 3</td>
        <td class="text-center"><?php echo $abiertos_por_locker3[0];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker3[1];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker3[2];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker3[3];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker3[4];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker3[5];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker3[6];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker3[7];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker3[8];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker3[9];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker3[10];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker3[11];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker3[12];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker3[13];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker3[14];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker3[15];?></td>
      </tr>
      <tr>
      <td class="text-center">Hangar 4</td>
        <td class="text-center"><?php echo $abiertos_por_locker4[0];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker4[1];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker4[2];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker4[3];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker4[4];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker4[5];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker4[6];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker4[7];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker4[8];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker4[9];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker4[10];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker4[11];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker4[12];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker4[13];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker4[14];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker4[15];?></td>
      </tr>
      <tr>
      <td class="text-center">Hangar 5</td>
        <td class="text-center"><?php echo $abiertos_por_locker5[0];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker5[1];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker5[2];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker5[3];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker5[4];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker5[5];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker5[6];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker5[7];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker5[8];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker5[9];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker5[10];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker5[11];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker5[12];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker5[13];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker5[14];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker5[15];?></td>
      </tr>
      <tr>
      <td class="text-center">Hangar 6</td>
        <td class="text-center"><?php echo $abiertos_por_locker6[0];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker6[1];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker6[2];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker6[3];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker6[4];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker6[5];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker6[6];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker6[7];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker6[8];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker6[9];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker6[10];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker6[11];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker6[12];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker6[13];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker6[14];?></td>
        <td class="text-center"><?php echo $abiertos_por_locker6[15];?></td>
      </tr>
    </tbody>
  </table>
                        </div>

         





                 
        </div>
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
   
    
   
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>

    
</body>

</html>