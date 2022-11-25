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
  <script src="js/locker9.js"></script>
  <script src="js/locker14.js"></script>
  <script src="js/locker11.js"></script>
  <script src="js/locker10.js"></script>
  <script src="js/locker8.js"></script>
  <script src="js/locker7.js"></script>
  <script src="js/locker6.js"></script>
  <script src="js/locker5.js"></script>
    <title>Document</title>
</head>
<body>
<div class="container-fluid mt-3">
  <h1 class="text-center">ESTATUS APARCABICIS SAS PUERTO</h1>
  <div class="row mx-auto text-center col-9">
  <div class="col-sm-1 p-3 operativa"></div>
    <div class="col *-* p-3 cajon pcerrada" id="puerta5">
        <h2 class="mt-3">Locker 5</h2>
        <div id="uPuerta5" class="mt-3">Usuario</div>
        <div id="ePuerta5" class="mt-3">Libre</div>
        <div><button type="button" class="btn btn-warning mt-3">Abrir puerta</button></div>

    </div>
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
  </div>
  <div class="col-9 mx-auto separador"></div>
  <div class="row mx-auto text-center col-9">
    <div class="col-sm-1 p-3 operativa"></div>
    <div class="col *-* p-3 cajon pabierta" id="puerta9">
        <h2 class="mt-3">Locker 9</h2>
        <div id="uPuerta9" class="mt-3"></div>
        <div id="ePuerta9" class="mt-3"></div>
        <div><button type="button" class="btn btn-warning mt-3">Abrir puerta</button></div>

    </div>
    <div class="col *-* p-3 cajon pcerrada " id="puerta10">
        <h2 class="mt-3">Locker 10</h2>
        <div id="uPuerta10" class="mt-3">Usuario</div>
        <div id="ePuerta10" class="mt-3">Reservado</div>
        <div><button type="button" class="btn btn-warning mt-3">Abrir puerta</button></div>
    </div>
    <div class="col *-* p-3 cajon pcerrada" id="puerta11">
        <h2 class="mt-3">Locker 11</h2>
        <div id="uPuerta11" class="mt-3">Usuario</div>
        <div id="ePuerta11" class="mt-3">Ocupado</div>
        <div><button type="button" class="btn btn-warning mt-3">Abrir puerta</button></div>
    </div>
    <div class="col *-* p-3 cajon pcerrada" id="puerta12">
        <h2 class="mt-3">Locker 12</h2>
        <div id="uPuerta12" class="mt-3">Usuario</div>
        <div id="ePuerta12" class="mt-3">Libre</div>
        <div><button type="button" class="btn btn-warning mt-3">Abrir puerta</button></div>
    </div>
  </div>
</div>
<script>
   window.onload = locker9();
   setInterval('locker9()',10000);
   window.onload = locker12();
   setInterval('locker12()',10000);
   window.onload = locker11();
   setInterval('locker11()',10000);
   window.onload = locker10();
   setInterval('locker10()',10000);
   window.onload = locker8();
   setInterval('locker8()',10000);
   window.onload = locker7();
   setInterval('locker7()',10000);
   window.onload = locker6();
   setInterval('locker6()',10000);
   window.onload = locker5();
   setInterval('locker5()',10000);
</script>
</body>
</html>