<?php
$ruta = dirname(dirname(dirname(dirname(dirname(__FILE__)))));
// die($ruta);
require_once($ruta.'/www/fpdf/fpdf.php');
$raiz = dirname(dirname(dirname(__FILE__)));
require_once($raiz.'/clientes/models/ClienteModel.php');
date_default_timezone_set('America/Bogota');
// echo 'desde prueba PDf ';
$clienteModel = new ClienteModel();
$infoCiente = $clienteModel->traerInscritoId($_REQUEST['id']); 
$oservacionesInscricion = 'Las cuotas se pagan durante todo el año, se paga por lo que se tiene y ofrece, no pagas más por venir más, ni menos por venir menos, el club permanece abierto todos los meses del año. Todas las cuotas se renuevan automáticamente, es tu responsabilidad realizar los cambios y gestiones que creas oportunos, al menos 5 días antes de que acabe el mes. La baja temporal implica incremento de cuota de 10 euros al mes.';
// echo $infoCiente['nombre'];
$pdf=new FPDF();
$pdf->AddPage();
    $posx = 10; 
    $posy = 5;
    $tamano = 180;
    $pdf->Image('../../logos/logoformulario.png',$posx,$posy,$tamano);
     $pdf->ln(30);
    $pdf->SetFont('Arial','',10);
    $pdf->Cell(180,6,'INSCRIPCION DEPORTISTA',0,1,'C');
    $pdf->ln(5);
    $pdf->SetFont('Arial','',10);
    $pdf->Cell(70,6,'NOMBRE',0,0,'');
    $pdf->Cell(110,6,'APELLIDOS',0,1,'');
    $pdf->SetFont('Arial','',10);
    $pdf->Cell(70,6,$infoCiente['nombre'],1,0,'');
    $pdf->Cell(110,6,$infoCiente['apellidos'],1,1,'');

    $pdf->ln(5);
    $pdf->SetFont('Arial','',10);
    $pdf->Cell(70,6,'Fecha Nacimiento',0,0,'');
    $pdf->Cell(55,6,'MOVIL',0,0,'');
    $pdf->Cell(55,6,'Email',0,1,'');
    $pdf->SetFont('Arial','',10);

    $pdf->Cell(70,6,$infoCiente['fechanacimiento'],1,0,'');
    $pdf->Cell(55,6,$infoCiente['movil'],1,0,'');
    $pdf->Cell(55,6,$infoCiente['email'],1,1,'');

    $pdf->ln(5);
    $pdf->SetFont('Arial','',10);
    $pdf->Cell(70,6,'Nacionalidad',0,0,'');
    $pdf->Cell(55,6,'DNI/NIE',0,0,'');
    $pdf->Cell(55,6,'Pasaporte',0,1,'');
    $pdf->SetFont('Arial','',10);

    $pdf->Cell(70,6,$infoCiente['nacionalidad'],1,0,'');
    $pdf->Cell(55,6,$infoCiente['dni'],1,0,'');
    $pdf->Cell(55,6,$infoCiente['pasaporte'],1,1,'');

    $pdf->ln(5);
    $pdf->SetFont('Arial','',10);
    $pdf->Cell(125,6,'Nombres y apellidos (padre/madre/tutor)',0,0,'');
    $pdf->Cell(70,6,'Dni/Nie/Pasaporte',0,1,'');
    $pdf->SetFont('Arial','',10);

    $pdf->Cell(125,6,$infoCiente['tutor'],1,0,'');
    $pdf->Cell(55,6,$infoCiente['dniTutor'],1,1,'');

    $pdf->ln(5);
    $pdf->SetFont('Arial','',10);
    $pdf->Cell(60,6,'Direccion',0,0,'');
    $pdf->Cell(40,6,'Poblacion',0,0,'');
    $pdf->Cell(25,6,'Cp',0,0,'');
    $pdf->Cell(55,6,'Colegio',0,1,'');
    $pdf->SetFont('Arial','',10);

    $pdf->Cell(60,6,$infoCiente['direccion'],1,0,'');
    $pdf->Cell(40,6,$infoCiente['poblacion'],1,0,'');
    $pdf->Cell(25,6,$infoCiente['cp'],1,0,'');
    $pdf->Cell(55,6,$infoCiente['colegio'],1,1,'');

    $pdf->ln(5);
    $pdf->SetFont('Arial','',10);
    $pdf->Cell(60,6,'No Cuenta',0,1,'');

    $pdf->SetFont('Arial','',10);

    $pdf->Cell(20,6,'ES__',1,0,'');
    $pdf->Cell(160,6,$infoCiente['nocuenta'],1,1,'');
     $pdf->ln(5);
      $pdf->MultiCell(180,6,iconv("UTF-8", "ISO-8859-1//TRANSLIT",$oservacionesInscricion),0,'J','0');




    $pdf->Output();

?>