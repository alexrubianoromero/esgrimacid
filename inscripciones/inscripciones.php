<?php
$ruta  = dirname(dirname(__FILE__));
// echo $ruta;
require_once($ruta.'/inscripciones/controllers/inscripcionesController.php');
$controller = new inscripcionesController();

?>