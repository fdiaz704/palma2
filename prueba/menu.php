<?php
require_once './modelo/Database.php';
require_once './modelo/Alertas.php';

$alertasNoResueltas = obtenerAlertas();
$hayAlertasNoResueltas = count($alertasNoResueltas) > 0;

$database = new Database();
$conn = $database->getConnection();
$query = "SELECT * FROM alertas WHERE resuelta = 0 AND Usuario IS NOT NULL AND Usuario != '0'";
$stmt = $conn->prepare($query);
$stmt->execute();
$alertasUsuarioNoResueltas = $stmt->fetchAll(PDO::FETCH_ASSOC);
$hayAlertasUsuarioNoResueltas = count($alertasUsuarioNoResueltas) > 0;


?>

<header>
    <div class="logo">
        <img src="./img/logo.svg" alt="Logo">
    </div>
    <nav>
        <ul>
            <li><a href="control_panel.php">Inicio</a></li>
            
            <!-- Dropdown para Estadísticas -->
            <li class="dropdown">
                <a href="javascript:void(0)" class="dropbtn">Aforadores</a>
                <div class="dropdown-content">
                    <a href="dashboard.php">Estadísticas Generales</a>
                    <a href="estadisticasAforadores.php">Estadísticas Personalizables</a>
                </div>
            </li>

            <!-- Dropdown para Aparcabicis -->
            <li class="dropdown">
                <a href="javascript:void(0)" class="dropbtn">Aparcabicis</a>
                <div class="dropdown-content">
                    <a href="aparcabicis1.php">Puerta del Sur</a>
                    <a href="aparcabicis2.php">Parque de Lisboa</a>
                    <a href="aparcabicis3.php">San José de Valderas</a>
                    <a href="aparcabicis4.php">Alcorcón Central</a>
                    <a href="aparcabicis5.php">Las Retamas</a>
                </div>
            </li>

            <!-- Alertas -->
            <li class="dropdown">
                <a href="javascript:void(0)" class="dropbtn">Alertas</a>
                <div class="dropdown-content">
                    <a href="alertas.php" class="<?php echo $hayAlertasNoResueltas ? 'alertas-highlight' : ''; ?>">
                        Alertas Aparcabicis<?php if ($hayAlertasNoResueltas) { echo '<span class="badge">!</span>'; } ?>
                    </a>
                    <a href="alertasUsuario.php" class="<?php echo $hayAlertasUsuarioNoResueltas ? 'alertas-highlight' : ''; ?>">
                        Alertas Usuarios<?php if ($hayAlertasUsuarioNoResueltas) { echo '<span class="badge">!</span>'; } ?>
                    </a>
                    <a href="confAlertas.php">Configuración Alertas</a>
                </div>
            </li>

            <!-- Otras opciones -->
            <li class="dropdown">
                <a href="javascript:void(0)" class="dropbtn">Gestión</a>
                <div class="dropdown-content">
                    <a href="gestion_usuarios.php">Gestión Usuarios</a>
                    <a href="manual_usuario.pdf" target="_blank">Descargar Manual</a>
                </div>
            </li>
        </ul>
    </nav>
    <div class="user-info">
        <span>Bienvenido, <?php echo $_SESSION['username']; ?></span>
        <form action="logout.php" method="post" style="display:inline;">
            <button type="submit" class="btn-logout">Cerrar Sesión</button>
        </form>
    </div>
</header>

<style>
    /* Menú principal */
    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 20px;
        background-color: #343a40;
        color: white;
    }

    .logo img {
        width: 150px;
    }

    nav ul {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        align-items: center;
    }

    nav ul li {
        margin: 0 15px;
        position: relative;
    }

    nav ul li a {
        color: white;
        text-decoration: none;
        padding: 10px 15px;
    }

    nav ul li a:hover {
        background-color: #495057;
        border-radius: 5px;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        background-color: #343a40;
        min-width: 160px;
        box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
        z-index: 1;
    }

    .dropdown-content a {
        color: white;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
    }

    .dropdown-content a:hover {
        background-color: #495057;
    }

    .dropdown:hover .dropdown-content {
        display: block;
    }

    /* Resaltado alertas */
    .alertas-highlight {
        color: red;
        font-weight: bold;
        position: relative;
    }

    .alertas-highlight::after {
        content: '⚠️';
        position: absolute;
        right: -25px;
        top: -15px;
        font-size: 25px;
    }

    .badge {
        background-color: red;
        color: white;
        padding: 3px 8px;
        border-radius: 50%;
        font-size: 12px;
        vertical-align: top;
        margin-left: 5px;
    }

    /* Información usuario */
    .user-info {
        display: flex;
        align-items: center;
    }

    .btn-logout {
        background-color: #b01c2e;
        color: white;
        padding: 8px 12px;
        border: none;
        cursor: pointer;
        border-radius: 5px;
        margin-left: 10px;
    }

    .btn-logout:hover {
        background-color: #8e1625;
    }
</style>
