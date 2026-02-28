<?php
session_start();
if (!isset($_SESSION['autenticado'])) {
    header("Location: index.php");
    exit();
}

require_once './modelo/Usuario.php';

$usuarioObj = new Usuario();
$usuarios = [];
$search = '';
$perPage = 10; //usuarios por página
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $perPage;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['actualizar'])) {
        $id = $_POST['id'];
        $correo = $_POST['correo'];
        $contrasena = $_POST['contrasena'];
        $usuarioObj->actualizarUsuario($id, $correo, $contrasena);
    } elseif (isset($_POST['eliminar'])) {
        $id = $_POST['id'];
        $usuarioObj->eliminarUsuario($id);
    } elseif (isset($_POST['crear'])) {
        $correo = $_POST['nuevo_correo'];
        $contrasena = $_POST['nueva_contrasena'];
        $usuarioObj->crearUsuario($correo, $contrasena);
    }
    header("Location: gestion_usuarios.php");
    exit();
}

if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $usuarios = $usuarioObj->buscarUsuarios($search, $perPage, $offset);
    $totalUsuarios = $usuarioObj->contarUsuariosBusqueda($search);
} else {
    $usuarios = $usuarioObj->obtenerUsuarios($perPage, $offset);
    $totalUsuarios = $usuarioObj->contarUsuarios();
}

$totalPages = ceil($totalUsuarios / $perPage);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
    <link rel="stylesheet" href="./estilo/estilo.css">
    <style>
        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .btn {
            padding: 10px 20px;
            background-color: #28a745;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #218838;
        }

        .btn-logout {
            background-color: #b01c2e;
            color: #fff;
        }

        .btn-logout:hover {
            background-color: #8e1625;
        }

        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            margin-bottom: 60px;
        }

        .pagination a {
            color: #333;
            padding: 10px 20px;
            text-decoration: none;
            border: 1px solid #ddd;
            margin: 0 5px;
        }

        .pagination a:hover {
            background-color: #f2f2f2;
        }

        .pagination .active {
            background-color: #b01c2e;
            color: white;
            border: 1px solid #b01c2e;
        }

        .search-container {
            margin-bottom: 20px;
            text-align: right;
        }

        .search-container input {
            padding: 10px;
            width: 200px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .search-container button {
            padding: 10px 20px;
            background-color: #b01c2e;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .search-container button:hover {
            background-color: #8e1625;
        }
    </style>
</head>
<body>
<?php include 'menu.php'; ?>
<main class="container">
    <h1>Gestión de Usuarios</h1>
    <h2>Crear Nuevo Usuario</h2>
    <form method="post" action="gestion_usuarios.php">
        <div class="form-group">
            <label for="nuevo_correo">Correo Electrónico</label>
            <input type="email" id="nuevo_correo" name="nuevo_correo" required>
        </div>
        <div class="form-group">
            <label for="nueva_contrasena">Contraseña</label>
            <input type="password" id="nueva_contrasena" name="nueva_contrasena" required>
        </div>
        <button type="submit" name="crear" class="btn">Crear Usuario</button>
    </form>
    <h2>Usuarios Existentes</h2> 
    <div class="search-container">
        <form method="get" action="gestion_usuarios.php">
            <input type="text" name="search" placeholder="Buscar usuario..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Buscar</button>
        </form>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Correo Electrónico</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
                <div class="export-container" style="text-align: right; margin-bottom: 20px;">
    <a href="exportar_usuarios.php" class="btn">Exportar a Excel</a>
</div>

            <tr>
                <form method="post" action="gestion_usuarios.php">
                    <td><?php echo htmlspecialchars($usuario['id']); ?></td>
                    <td><input type="email" name="correo" value="<?php echo htmlspecialchars($usuario['correo']); ?>" required></td>
                    <td>
                        <input type="password" name="contrasena" placeholder="Nueva contraseña" required>
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($usuario['id']); ?>">
                        <button type="submit" name="actualizar" class="btn">Actualizar</button>
                        <button type="submit" name="eliminar" class="btn btn-logout">Eliminar</button>
                    </td>
                </form>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="gestion_usuarios.php?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search); ?>" class="<?php echo ($i == $page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
    </div>
</main>
<?php include 'footer.php'; ?>
</body>
</html>
