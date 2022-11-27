<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/prueba.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="js/lockers.js"></script>

    <title>Document</title>
</head>

<body>
    <div class="container-fluid mt-3">
        <h1 class="text-center">ESTATUS APARCABICIS SAS PUERTO</h1>
        <div class="row mx-auto text-center col-9">
            <div class="col-sm-1 p-3 operativa"></div>
            <div class="col *-* p-3 cajon pcerrada" id="puerta2">
                <h2 class="mt-3">Locker 2</h2>
                <div id="uPuerta2" class="mt-3">Usuario</div>
                <div id="ePuerta2" class="mt-3">Libre</div>
                <div><button type="button" class="btn btn-warning mt-3">Abrir puerta</button></div>

            </div>
            <div id="puerta3" class="col *-* p-3 cajon pcerrada">
                <h2 class="mt-3">Locker 3</h2>
                <div id="uPuerta3" class="mt-3">Usuario</div>
                <div id="ePuerta3" class="mt-3">Reservado</div>
                <div><button type="button" class="btn btn-warning mt-3">Abrir puerta</button></div>
            </div>
            <div class="col *-* p-3 cajon pcerrada" id="puerta4">
                <h2 class="mt-3">Locker 4</h2>
                <div id="uPuerta4" class="mt-3">Usuario</div>
                <div id="ePuerta4" class="mt-3">Ocupado</div>
                <div><button type="button" class="btn btn-warning mt-3">Abrir puerta</button></div>
            </div>
            <div class="col *-* p-3 cajon pcerrada" id="puerta5">
                <h2 class="mt-3">Locker 5</h2>
                <div id="uPuerta5" class="mt-3">Usuario</div>
                <div id="ePuerta5" class="mt-3">Libre</div>
                <div><button type="button" class="btn btn-warning mt-3">Abrir puerta</button></div>
            </div>
        </div>
        <div class="col-9 mx-auto separador"></div>
        <div class="row mx-auto text-center col-9">
            <div class="col-sm-1 p-3 operativa"></div>
            <div class="col *-* p-3 cajon pcerrada " id="puerta6">
                <h2 class="mt-3">Locker 6</h2>
                <div id="uPuerta6" class="mt-3">Usuario</div>
                <div id="ePuerta6" class="mt-3">Reservado</div>
                <div><button type="button" class="btn btn-warning mt-3">Abrir puerta</button></div>
            </div>
            <div class="col *-* p-3 cajon pcerrada" id="puerta7">
                <h2 class="mt-3">Locker 7</h2>
                <div id="uPuerta7" class="mt-3">Usuario</div>
                <div id="ePuerta7" class="mt-3">Ocupado</div>
                <div><button type="button" class="btn btn-warning mt-3">Abrir puerta</button></div>
            </div>
            <div class="col *-* p-3 cajon pcerrada" id="puerta8">
                <h2 class="mt-3">Locker 8</h2>
                <div id="uPuerta8" class="mt-3">Usuario</div>
                <div id="ePuerta8" class="mt-3">Libre</div>
                <div><button type="button" class="btn btn-warning mt-3">Abrir puerta</button></div>
            </div>
            <div class="col *-* p-3 cajon pabierta" id="puerta9">
                <h2 class="mt-3">Locker 9</h2>
                <div id="uPuerta9" class="mt-3"></div>
                <div id="ePuerta9" class="mt-3"></div>
                <div><button type="button" class="btn btn-warning mt-3">Abrir puerta</button></div>

            </div>

        </div>
    </div>
    <script>
        window.onload = lockers();
        setInterval('lockers()', 1000);
    </script>
</body>

</html>