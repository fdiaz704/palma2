<?php
error_reporting(E_ERROR);
include("session.php");


$apcbi = $_GET['apcbi'];
$apcid = $_GET['apcid'];

$query = "SELECT * FROM PLAZAS WHERE pla_apbid=$apcid";
$result = filterRecord($query);

function filterRecord($query)
{
  include("config.php");
  $filter_result = mysqli_query($mysqli, $query);
  return $filter_result;
}
?>
<!DOCTYPE html>
<html>

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="css/mystyle1.css" />
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

  <style>
    /* .vertical-center { */
    /* margin: 0; */
    /* position: relative; */
    /* top: 90%; */
    /* left: 40%; */
    /* -ms-transform: translateY(-50%);
  transform: translateY(-50%); */
    /* } */
  </style>

  <script type="text/javascript">
    function tiempoReal() {
      var work = <?= $apcid ?>;
      var tabla = $.ajax({
        url: 'tablaConsulta.php',
        type: 'get',
        data: {
          apcid: work
        },
        dataType: 'text',
        async: false
      }).responseText;

      document.getElementById("miTabla").innerHTML = tabla;
    }
    setInterval(tiempoReal, 10);
  </script>
</head>

<body>

  <div class="icon-bar">
    <a class="logo" href=""><img src="./images/emisalbamenu.png"></a>
    <a href="home.php"><i class="fa fa-home"></i></a>
    <a href="users.php"><i class="fa fa-bicycle"></i></a>
    <a href="registration.php"><i class="fa fa-plus"></i></a>
    <a href="print_all.php" target="_blank"><i class="fa fa-print"></i></a>
    <a href="logout.php"><i class="fa fa-power-off" style="color:red;"></i></a>
  </div>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <div>
    <h1><?php echo DB_CITY; ?></h1>
    <h1><?php echo $apcid . ' - ' . $apcbi; ?></h1>
    <hr />

  </div>

  <div class="containerdos">
    <div>

    </div>
    <div>
      Capacidad: 6
    </div>
    <div>
      Con carga elect.: 3
    </div>
    <div>
      Sin carga elect.: 3
    </div>
    <div>

    </div>
    <div>

    </div>
    <div>
      En uso: 6
    </div>
    <div>
      Con carga elect.: 3
    </div>
    <div>
      Sin carga elect.: 3
    </div>
    <div></div>


  </div>
  <hr>
  <br />

  <?php

  echo "<div class='containertres'> 
<div class='containervertical'>
<div></div>
<div><h2>-</h2></div>
<div></div>
<div></div>
</div>
<div>
<section id='miTabla'>
</section>
</div>";

  echo "
<div>
</div>
";
  echo "</div>
<div class='containervertical'>
<div></div>
<div><h2>-</h2></div>
<div'></div>
<div></div>
</div>";

  ?>


  <script type="text/javascript">
    // Load the Visualization API and the corechart package.
    google.charts.load('current', {
      'packages': ['corechart']
    });

    // Set a callback to run when the Google Visualization API is loaded.
    google.charts.setOnLoadCallback(drawChart);

    // Callback that creates and populates a data table,
    // instantiates the pie chart, passes in the data and
    // draws it.
    function drawChart() {

      // Create the data table.
      var data = new google.visualization.DataTable();
      data.addColumn('string', 'Topping');
      data.addColumn('number', 'uso');
      //HACK Both charts with real data
      data.addRows([
        ['1', <?php echo "10"; ?>],
        ['2', 1],
        ['3', 9],
        ['4', 11],
        ['5', 12],
        ['6', 10],
        ['7', 12],
        ['8', 14],
        ['9', 12],
        ['10', 14],
        ['11', 13]
      ]);

      // Set chart options
      var options = {
        'title': 'Gráfico de ocupación',
        'width': 500,
        'height': 300
      };
      var data1 = new google.visualization.DataTable();
      data1.addColumn('string', 'Topping');
      data1.addColumn('number', 'uso');
      data1.addRows([
        ['1', 10],
        ['2', 1],
        ['3', 9],
        ['4', 11],
        ['5', 12],
        ['6', 10],
        ['7', 12],
        ['8', 14],
        ['9', 12],
        ['10', 14],
        ['11', 13]
      ]);

      // Set chart options
      var options1 = {
        'title': 'Gráfico de ocupación',
        'width': 500,
        'height': 300
      };

      // Instantiate and draw our chart, passing in some options.
      var chart = new google.visualization.BarChart(document.getElementById('chart_div'));
      var chart1 = new google.visualization.BarChart(document.getElementById('chart1_div'));
      chart.draw(data, options);
      chart1.draw(data1, options1);
    }
  </script>
  <script type="text/javascript">
    $(document).ready(function() {



    });
  </script>
</body>

</html>