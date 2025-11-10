<?php
$raiz = dirname(dirname(dirname(__file__)));
require_once($raiz.'/conexion/Conexion.php');

class EmpresaModel extends Conexion
{
    
    public function __construct()
    {

    } 

    public function traerInfoEmpresa()
    {
        $sql ="select * from empresa ";
        // die($sql); 
        $query = $this->connectMysql()->prepare($sql); 
        $query -> execute(); 
        $results = $query -> fetch(PDO::FETCH_ASSOC); 
        $this->desconectar();
        return $results;
    } 
}

?>