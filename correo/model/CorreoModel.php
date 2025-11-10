<?php

$raiz = dirname(dirname(dirname(__file__)));
require_once($raiz.'/conexion/Conexion.php');

class correoModel extends Conexion
{
    function traerInfoConfigCorreo()
    {
        // die ('buenas 123'); 
        $sql ="select * from correoConfig";
         $query = $this->connectMysql()->prepare($sql); 
        $query -> execute(); 
        $results = $query -> fetch(PDO::FETCH_ASSOC); 
        $this->desconectar();
        return $results;
    }
}
