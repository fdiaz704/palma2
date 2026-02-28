<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="./estilo/estilo.css">
</head>
<body class="registro-body">
    <div class="container">
        <div class="register-box">
            <h2>Registro de Usuario</h2>
            <form action="registro_procesar.php" method="post">
                <div class="input-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Introduce una dirección de correo válida.">
                </div>
                <div class="input-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" required pattern="[A-Za-z\s]+" title="El nombre debe contener solo letras y espacios.">
                </div>
                <div class="input-group">
                    <label for="apellidos">Apellidos</label>
                    <input type="text" id="apellidos" name="apellidos" required pattern="[A-Za-z\s]+" title="Los apellidos deben contener solo letras y espacios.">
                </div>
                <div class="input-group">
                    <label for="dni">DNI</label>
                    <input type="text" id="dni" name="dni" required pattern="\d{8}[A-Za-z]" title="El DNI debe contener 8 números seguidos de una letra.">
                </div>
                <div class="input-group">
                    <label for="calle">Calle/Avenida/Plaza</label>
                    <input type="text" id="calle" name="calle" required pattern=".{3,}" title="Debe contener al menos 3 caracteres.">
                </div>
                <div class="input-group-inline">
                    <div class="input-group">
                        <label for="portal">Portal</label>
                        <input type="text" id="portal" name="portal" required pattern="\d+[A-Za-z]?" title="Debe contener solo números, opcionalmente seguido de una letra.">
                    </div>
                    <div class="input-group">
                        <label for="puerta">Puerta</label>
                        <input type="text" id="puerta" name="puerta" required pattern="\d+[A-Za-z]?" title="Debe contener solo números, opcionalmente seguido de una letra.">
                    </div>
                </div>
                <div class="input-group">
                    <label for="codigo_postal">Código Postal</label>
                    <input type="text" id="codigo_postal" name="codigo_postal" required pattern="\d{5}" title="Debe contener 5 dígitos.">
                </div>
                <div class="input-group">
                    <label for="ciudad">Ciudad</label>
                    <input type="text" id="ciudad" name="ciudad" required pattern="[A-Za-z\s]+" title="Debe contener solo letras y espacios.">
                </div>
                <div class="input-group">
                    <label for="provincia">Provincia</label>
                    <input type="text" id="provincia" name="provincia" required pattern="[A-Za-z\s]+" title="Debe contener solo letras y espacios.">
                </div>
                <div class="input-group">
                    <label for="telefono">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono" required pattern="\d{9}" title="El número de teléfono debe contener 9 dígitos.">
                </div>
                <div class="input-group">
                    <label for="contrasena">Contraseña</label>
                    <input type="password" id="contrasena" name="contrasena" required pattern=".{6,}" title="La contraseña debe tener al menos 6 caracteres.">
                </div>
                <button type="submit" class="btn">Registrarse</button>
            </form>
            <div class="login-link">
                <p>¿Ya tienes una cuenta? <a href="index.php">Inicia sesión</a></p>
            </div>
        </div>
    </div>
</body>
</html>
