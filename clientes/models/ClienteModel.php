<?php
$ruta = dirname(dirname(dirname(__FILE__)));
// die('llego a opciones'.$ruta);
require_once($ruta.'/conexion/Conexion.php');

class ClienteModel extends Conexion
{
    public function traerInscritos()
    {
        $sql = "select * from cliente0 order by idcliente desc ";
        $query = $this->connectMysql()->prepare($sql); 
         $query -> execute(); 
        $results = $query -> fetchAll(PDO::FETCH_ASSOC); 
        $this->desconectar();
        return $results;
    }
    public function traerInscritoId($id)
    {
        $sql = "select * from cliente0 where idcliente = '".$id."' ";
        // die($sql);
        $query = $this->connectMysql()->prepare($sql); 
         $query -> execute(); 
        $results = $query -> fetch(PDO::FETCH_ASSOC); 
        $this->desconectar();
        return $results;
    }
    
    public function registrarInscripcion($request)
    {
        $sql ="insert into cliente0 (nombre,apellidos,fechanacimiento,movil,email,nacionalidad,dni,pasaporte,tutor
        ,dniTutor,direccion,poblacion,cp,nocuenta)  
        values(
        '".$request['nombre']."'
        ,'".$request['apellidos']."'
        ,'".$request['fechanacimiento']."'
        ,'".$request['movil']."'
        ,'".$request['email']."'
        ,'".$request['nacionalidad']."'
        ,'".$request['dni']."'
        ,'".$request['pasaporte']."'
        ,'".$request['tutor']."'
        ,'".$request['dniTutor']."'
        ,'".$request['direccion']."'
        ,'".$request['poblacion']."'
        ,'".$request['cp']."'
        ,'".$request['nocuenta']."'
        
        )";
        // die($sql);
        $query = $this->connectMysql()->prepare($sql); 
        $query -> execute(); 
        $this->desconectar();
    }

}




?>