<?php
session_start();
if (!isset($_SESSION['autenticado'])) {
    header("Location: index.php");
    exit();
}

require_once './modelo/Database.php';
require_once './modelo/Alertas.php';

// Resolver alerta como resuelta
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resolver'])) {
    $idAlerta = $_POST['idAlerta'];
    $database = new Database();
    $conn = $database->getConnection();
    $sql = "UPDATE alertas SET resuelta = 1 WHERE idAlerta = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(1, $idAlerta, PDO::PARAM_INT);
    $stmt->execute();
    header("Location: alertas.php");
    exit();
}

// Obtener las alertas no resueltas con Usuario NULL o '0'
$database = new Database();
$conn = $database->getConnection();
$query = "SELECT idAlerta, tipoAlerta, descripcionAlerta, horaAlerta, IdAparcabicis 
          FROM alertas 
          WHERE resuelta = 0 AND (Usuario IS NULL OR Usuario = '0')";
$stmt = $conn->prepare($query);
$stmt->execute();
$alertas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alertas</title>
    <link rel="stylesheet" href="./estilo/estilo.css">
    <style>
        .alert-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 20px;
        }

        .alert-card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
            margin: 10px 0;
            padding: 20px;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .alert-card h3 {
            margin: 0 0 10px;
            color: #b01c2e;
        }

        .alert-card p {
            margin: 0 0 20px;
            color: #333;
        }

        .alert-card button {
            background-color: #28a745;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            align-self: flex-end;
        }

        .alert-card button:hover {
            background-color: #218838;
        }

        /* Estilo modal */
        .dialog-container {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 10;
        }

        .dialog-box {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }

        .dialog-box p {
            margin-bottom: 20px;
            color: #333;
            font-size: 18px;
        }

        .dialog-box button {
            background-color: #b01c2e;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            margin: 0 10px;
            font-size: 16px;
        }

        .dialog-box button:hover {
            background-color: #8e1625;
        }

        .dialog-box .cancel-btn {
            background-color: #6c757d;
        }

        .dialog-box .cancel-btn:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
<?php include 'menu.php'; ?>
<main class="alert-container">
    <?php foreach ($alertas as $alerta): ?>
        <div class="alert-card" data-id="<?php echo htmlspecialchars($alerta['idAlerta']); ?>">
            <h3><?php echo htmlspecialchars($alerta['tipoAlerta']); ?></h3>
            <p><?php echo htmlspecialchars($alerta['descripcionAlerta']); ?></p>
            <p><strong>Hora:</strong> <?php echo htmlspecialchars($alerta['horaAlerta']); ?></p>
            <p><strong>ID Aparcabicis:</strong> <?php echo htmlspecialchars($alerta['IdAparcabicis']); ?></p>
            <form id="form-resolver-<?php echo htmlspecialchars($alerta['idAlerta']); ?>" method="post" action="alertas.php">
                <input type="hidden" name="idAlerta" value="<?php echo htmlspecialchars($alerta['idAlerta']); ?>">
                <button type="button" class="resolve-btn">Aceptar</button>
                <input type="hidden" name="resolver" value="1">
            </form>
        </div>
    <?php endforeach; ?>
</main>

<div class="dialog-container" id="dialog">
    <div class="dialog-box">
        <p>¿Quieres dar por resuelta la incidencia?</p>
        <button id="confirm-btn">Aceptar</button>
        <button id="cancel-btn" class="cancel-btn">Cancelar</button>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const resolveButtons = document.querySelectorAll('.resolve-btn');
        const dialog = document.getElementById('dialog');
        let currentCard = null;

        resolveButtons.forEach(button => {
            button.addEventListener('click', function() {
                currentCard = this.closest('.alert-card');
                dialog.style.display = 'flex';
            });
        });

        document.getElementById('confirm-btn').addEventListener('click', function() {
            if (currentCard) {
                const form = currentCard.querySelector('form');
                form.submit();
                currentCard.remove();
                dialog.style.display = 'none';
            }
        });

        document.getElementById('cancel-btn').addEventListener('click', function() {
            dialog.style.display = 'none';
        });
    });
</script>
<?php include 'footer.php'; ?>
</body>
</html>
