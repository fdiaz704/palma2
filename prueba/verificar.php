<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Código</title>
    <link rel="stylesheet" href="./estilo/estilo.css">
</head>
<body>
    <div class="container">
        <div class="login-box">
        <img src="./img/logo.svg" alt="Logo" class="logo logo-index">
            <h2>Verificación</h2>
            <form action="verificar_2fa_procesar.php" method="post">
                <div class="input-group">
                    <label for="codigo">Código de Verificación</label>
                    <input type="text" id="codigo" name="codigo" required>
                </div>
                <button type="submit" class="btn">Verificar</button>
            </form>
        </div>
    </div>
</body>
</html>
