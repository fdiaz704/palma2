<?php
require('fpdf/fpdf.php');
include('config.php');

$pdf = new FPDF();
///var_dump(get_class_methods($pdf));

$pdf->AddPage();
$pdf->SetFont('Arial','',10);
$pdf->Cell(50,10,'Date:'.date('d-m-Y').'',0,"R");
$pdf->Ln(15);
$pdf->SetFont('Arial','B',18);
$pdf->Cell(285,10,'Lineas',1,1,"C");
$pdf->SetFont('Arial','B',12);
$pdf->Cell(10,8,'ID.',1,0,"C");
$pdf->Cell(20,8,'Linea',1,0,"C");
$pdf->Cell(135,8,'URL',1,0,"C");
$pdf->Cell(75,8,'Notas',1,0,"C");
$pdf->Cell(45,8,'Fecha Reg./Act.',1,0,"C");

$query="SELECT * FROM AVSA_pantallas_BUS";
$result = mysqli_query($mysqli, $query);
$no=0;
while($row = mysqli_fetch_array($result)){
	$no=$no+1;
	$pdf->Ln(8);
	$pdf->SetFont('Arial','',10);
	$pdf->Cell(10,8,$row['ID'],1,0,"C");
	$pdf->Cell(20,8,$row['Linea'],1);
	$pdf->Cell(135,8,$row['Link'],1);
	$pdf->Cell(75,8,$row['Notas'],1);
	$pdf->Cell(45,8,$row['Fecha_registro'],1);
}
$pdf->Output();
?>
