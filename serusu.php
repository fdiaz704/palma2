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
        <h2 class="text-center pb-0">Gestión de usuarios</h2>

<form id="userForm" method="post" class="mx-3 mt-1">
    <div class="form-row">
        <div class="col">
            <input type="text" class="form-control" id="email" placeholder="Correo Electrónico" name="email">
        </div>
        <div class="col">
            <input type="password" class="form-control" placeholder="Contraseña"  name="password" id="password">
        </div>
        <div class="col">
            <input type="text" class="form-control" placeholder="Nombre"  name="name" id="name">
        </div>
        <div class="col">
            <input type="text" class="form-control" placeholder="DNI"  name="dni" id="dni">
        </div>
    </div>
    <div class="form-row mt-3">
        <div class="col">
            <input type="text" class="form-control" placeholder="Dirección"  name="address" id="address">
        </div>
        <div class="col">
            <input type="text" class="form-control" placeholder="Código postal"  name="cp" id="cp">
        </div>
        <div class="col">
            <input type="text" class="form-control" placeholder="Ciudad"  name="ciudad" id="ciudad">
        </div>
    </div>
    <input type="hidden" id="formMode" value="0"> <!-- 0 for create, 1 for update -->
    <input type="submit" id="submitButton" class="btn btn-success mt-3" value="Crear">
</form>
<table id="usersTable" class="table table-striped m-2">
    <thead>
        <tr>
            <th>Email</th>
            <th>Contraseña</th>
            <th>Nombre</th>
            <th>DNI</th>
            <th>Dirección</th>
            <th>Código Postal</th>
            <th>Ciudad</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        
    </tbody>
</table>
</div>
<script>
$(document).ready(function(){
    $.ajax({
        url: 'process.php',
        type: 'post',
        data: {action: 'read'},
        success: function(response){
            let resp = JSON.parse(response);
            let users = resp.users;

            // Limpiar la tabla
            $('#usersTable tbody').empty();

            // Llenar la tabla con los datos de los usuarios
            $.each(users, function(i, user){
                let rowHtml = '<tr>' +
                    '<td>' + user.ti_user + '</td>' +
                    '<td>' + user.ti_password + '</td>' +
                    '<td>' + user.ti_name + '</td>' +
                    '<td>' + user.ti_dni + '</td>' +
                    '<td>' + user.ti_address + '</td>' +
                    '<td>' + user.ti_cp + '</td>' +
                    '<td>' + user.ti_city + '</td>' +
                    '<td><button class="editButton">Editar</button> <button class="deleteButton">Borrar</button></td>' +
                    '</tr>';
                $('#usersTable tbody').append(rowHtml);
            });
        }
    });
});

$("#userForm").on('submit', function(e) {
    e.preventDefault();

    let formMode = $('#formMode').val();
    let action = formMode == '0' ? 'create' : 'update';
    let email = $('#email').val();
    let name = $('#name').val();
    let password = $('#password').val();
    let dni = $('#dni').val();
    let address = $('#address').val();
    let cp = $('#cp').val();
    let ciudad = $('#ciudad').val();

    $.ajax({
        url: 'process.php',
        type: 'post',
        data: {
            action: action,
            email: email,           
            name: name,
            password: password,
            dni: dni,
            address : address,
            cp: cp,
            ciudad: ciudad
        },
        success: function(response){
            let resp = JSON.parse(response);

            // If the user was successfully created, add a new row to the table
            if (resp.message == 'Usuario creado exitosamente.')
            {
                let rowHtml = '<tr>' +
                    '<td>' + email + '</td>' +
                    '<td>' + password + '</td>' +
                    '<td>' + name + '</td>' +
                    '<td>' + dni + '</td>' +
                    '<td>' + address + '</td>' +
                    '<td>' + cp + '</td>' +
                    '<td>' + ciudad + '</td>' +
                    '<td><button class="editButton">Editar</button> <button class="deleteButton">Borrar</button></td>' +
                    '</tr>';
                $('#usersTable tbody').append(rowHtml);
            }

            // Reset the form and change the form mode and submit button text back to 'Create'
            $('#userForm')[0].reset();
            $('#formMode').val('0');
            $('#submitButton').val('Crear');

            alert(resp.message);
        }
    });
});

$('#usersTable').on('click', '.editButton', function(){
    let row = $(this).closest('tr');
    let email = row.find('td:nth-child(1)').text();
    let password = row.find('td:nth-child(2)').text();
    let name = row.find('td:nth-child(3)').text();
    let dni = row.find('td:nth-child(4)').text();
    let address = row.find('td:nth-child(5)').text();
    let cp = row.find('td:nth-child(6)').text();
    let ciudad = row.find('td:nth-child(7)').text();

    // now fill the form with the data
    $('#formMode').val('1'); // switch to update mode
    $('#submitButton').val('Actualizar'); // change the submit button text
    $('#email').val(email);
    $('#password').val(password);
    $('#name').val(name);
    $('#dni').val(dni);
    $('#address').val(address);
    $('#cp').val(cp);
    $('#ciudad').val(ciudad);
});
</script>
        
            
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