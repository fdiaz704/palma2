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
    <script src="js/lockers71.js"></script>
    <script src="js/aperturas.js"></script>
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

        
        <div id="layoutSidenav_content">
        <h1 class="text-center"><img src="./assets/img/rotuloStatus1.png" alt=""></h1>
        <div class="row container mx-auto">
                <div class="col-sm-2 operativa"></div>
                <div class="col-sm-9">
                <div class="row text-center">
                    <div class="col-sm-3 p-3 cajon " id="puerta1">
                        <h2 class="mt-3">Locker 1</h2>
                        <div id="uPuerta1" class="mt-3">Usuario</div>
                        <div id="ePuerta1" class="mt-3 pabierta">Libre</div>
                        <div><button onclick="apertura1()" type="button"   class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza1()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo1()" type="button"   class="btn btn-info mt-3 botonBloquear">Bloquear Locker</button></div>
                    </div>
                    <div id="puerta2" class="col-sm-3 p-3 cajon ">
                        <h2 class="mt-3">Locker 2</h2>
                        <div id="uPuerta2" class="mt-3">Usuario</div>
                        <div id="ePuerta2" class="mt-3 pabierta">Reservado</div>
                        <div><button type="button" onclick="apertura2()" class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza2()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo2()" type="button"   class="btn btn-info mt-3">Bloquear Locker</button></div>
                    </div>
                    <div class="col-sm-3 p-3 cajon " id="puerta3">
                        <h2 class="mt-3">Locker 3</h2>
                        <div id="uPuerta3" class="mt-3">Usuario</div>
                        <div id="ePuerta3" class="mt-3 pabierta">Ocupado</div>
                        <div><button type="button" onclick="apertura3()" class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza3()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo3()" type="button"   class="btn btn-info mt-3">Bloquear Locker</button></div>
                    </div>
                    <div class="col-sm-3 p-3 cajon " id="puerta4">
                        <h2 class="mt-3">Locker 4</h2>
                        <div id="uPuerta4" class="mt-3">Usuario</div>
                        <div id="ePuerta4" class="mt-3 pabierta">Libre</div>
                        <div><button type="button" onclick="apertura4()" class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza4()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo4()" type="button"   class="btn btn-info mt-3">Bloquear Locker</button></div>
                    </div>
                    <div class="col-sm-12 separador"></div>
                </div>
                  <div class="row text-center">
                    <div class="col *-* p-3 cajon  " id="puerta5">
                        <h2 class="mt-3">Locker 5</h2>
                        <div id="uPuerta5" class="mt-3">Usuario</div>
                        <div id="ePuerta5" class="mt-3 pabierta">Reservado</div>
                        <div><button type="button" onclick="apertura5()" class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza5()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo5()" type="button"   class="btn btn-info mt-3">Bloquear Locker</button></div>
                    </div>
                    <div class="col *-* p-3 cajon " id="puerta6">
                        <h2 class="mt-3">Locker 6</h2>
                        <div id="uPuerta6" class="mt-3">Usuario</div>
                        <div id="ePuerta6" class="mt-3 pabierta">Ocupado</div>
                        <div><button type="button" onclick="apertura6()" class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza6()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo6()" type="button"   class="btn btn-info mt-3">Bloquear Locker</button></div>
                    </div>
                    <div class="col *-* p-3 cajon " id="puerta7">
                        <h2 class="mt-3">Locker 7</h2>
                        <div id="uPuerta7" class="mt-3">Usuario</div>
                        <div id="ePuerta7" class="mt-3 pabierta">Libre</div>
                        <div><button type="button" onclick="apertura7()" class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza7()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo7()" type="button"   class="btn btn-info mt-3">Bloquear Locker</button></div>
                    </div>
                    <div class="col *-* p-3 cajon " id="puerta8">
                        <h2 class="mt-3">Locker 8</h2>
                        <div id="uPuerta8" class="mt-3 ">Usuario</div>
                        <div id="ePuerta8" class="mt-3 pabierta">Libre</div>
                        <div><button type="button" onclick="apertura8()" class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza8()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo8()" type="button"   class="btn btn-info mt-3">Bloquear Locker</button></div>

                    </div>
                    <script>
                    window.onload = lockers();
                    setInterval('lockers()', 60000);


                    

                    </script>
                  </div>
                </div>
        </div>
        <div></br></div>
        <div class="row container mx-auto">
                <div class="col-sm-2 operativa"></div>
                <div class="col-sm-9">
                <div class="row text-center">
                    <div class="col-sm-3 p-3 cajon " id="puerta9">
                        <h2 class="mt-3">Locker 9</h2>
                        <div id="uPuerta9" class="mt-3">Usuario</div>
                        <div id="ePuerta9" class="mt-3 pabierta">Libre</div>
                        <div><button type="button" onclick="apertura9()" class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza9()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo9()" type="button"   class="btn btn-info mt-3">Bloquear Locker</button></div>
                    </div>
                    <div id="puerta10" class="col-sm-3 p-3 cajon ">
                        <h2 class="mt-3">Locker 10</h2>
                        <div id="uPuerta10" class="mt-3">Usuario</div>
                        <div id="ePuerta10" class="mt-3 pabierta">Reservado</div>
                        <div><button type="button" onclick="apertura10()" class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza10()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo10()" type="button"   class="btn btn-info mt-3">Bloquear Locker</button></div>
                    </div>
                    <div class="col-sm-3 p-3 cajon " id="puerta11">
                        <h2 class="mt-3">Locker 11</h2>
                        <div id="uPuerta11" class="mt-3">Usuario</div>
                        <div id="ePuerta11" class="mt-3 pabierta">Ocupado</div>
                        <div><button type="button" onclick="apertura11()" class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza11()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo11()" type="button"   class="btn btn-info mt-3">Bloquear Locker</button></div>
                    </div>
                    <div class="col-sm-3 p-3 cajon " id="puerta12">
                        <h2 class="mt-3">Locker 12</h2>
                        <div id="uPuerta12" class="mt-3">Usuario</div>
                        <div id="ePuerta12" class="mt-3 pabierta">Libre</div>
                        <div><button type="button" onclick="apertura12()"  class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza12()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo12()" type="button"   class="btn btn-info mt-3">Bloquear Locker</button></div>
                    </div>
                    <div class="col-sm-12 separador"></div>
                </div>
                  <div class="row text-center">
                    <div class="col *-* p-3 cajon  " id="puerta13">
                        <h2 class="mt-3">Locker 13</h2>
                        <div id="uPuerta13" class="mt-3">Usuario</div>
                        <div id="ePuerta13" class="mt-3 pabierta">Reservado</div>
                        <div><button type="button" onclick="apertura13()" class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza13()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo13()" type="button"   class="btn btn-info mt-3">Bloquear Locker</button></div>
                    </div>
                    <div class="col *-* p-3 cajon " id="puerta14">
                        <h2 class="mt-3">Locker 14</h2>
                        <div id="uPuerta14" class="mt-3">Usuario</div>
                        <div id="ePuerta14" class="mt-3 pabierta">Ocupado</div>
                        <div><button type="button" onclick="apertura14()" class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza14()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo14()" type="button"   class="btn btn-info mt-3">Bloquear Locker</button></div>
                    </div>
                    <div class="col *-* p-3 cajon " id="puerta15">
                        <h2 class="mt-3">Locker 15</h2>
                        <div id="uPuerta15" class="mt-3">Usuario</div>
                        <div id="ePuerta15" class="mt-3 pabierta">Libre</div>
                        <div><button type="button" onclick="apertura15()" class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza15()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo15()" type="button"   class="btn btn-info mt-3">Bloquear Locker</button></div>
                    </div>
                    <div class="col *-* p-3 cajon " id="puerta16">
                        <h2 class="mt-3">Locker 16</h2>
                        
                        <div id="uPuerta16" class="mt-3 ">Usuario</div>
                        <div id="ePuerta16" class="mt-3 pabierta">Libre</div>
                        <div><button type="button" onclick="apertura16()" class="btn btn-warning mt-3">Abrir puerta</button></div>
                        <div><button onclick="if (!confirm('Si realiza esta acción el usuario ya no podrá abrir el locker')) { return; } finaliza16()" type="button"   class="btn btn-success mt-3">Fin Sesión</button></div>
                        <div><button onclick="if (!confirm('Esta reservando este espacio como administrador')) { return; } bloqueo16()" type="button"   class="btn btn-info mt-3">Bloquear Locker</button></div>

                    </div>
                    <script>
                    window.onload = lockers();
                    setInterval('lockers()', 60000);
                    </script>
                  </div>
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
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/datatables-demo.js"></script>
</body>

</html>