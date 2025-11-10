<?php
$ruta = dirname(dirname(dirname(__FILE__)));
// die('inscripciones'.$ruta); 
require_once($ruta.'/inscripciones/views/inscripcionesView.php');
require_once($ruta.'/clientes/models/ClienteModel.php');
require_once($ruta.'/empresa/model/EmpresaModel.php');
require_once($ruta.'/correo/EnviarCorreoPhpMailer.class.php');
require_once($ruta.'/correo/model/CorreoModel.php');
require_once($ruta.'/vista/vista.php');
// require_once($ruta.'/correo/EnviarCorreoPhpMailer.class.php');
// require_once($ruta.'/billetes/models/BilleteModel.php');
// require_once($ruta.'/calculadora/views/calculadoraView.php');

class inscripcionesController
{
  protected $clienteModel;
//   protected $correo;
  
//   protected $itemModel;
//   protected $billeteModel;
  protected $view;
  protected $enviarCorreo; 
  protected $CorreoModel; 
  protected $EmpresaModel;
  
  public function __construct()
  {
        // echo 'desde controllador';
      $this->clienteModel = new ClienteModel();
        //  $this->EmpresaModel = new EmpresaModel();
        $this->CorreoModel = new CorreoModel();
        $this->EmpresaModel = new EmpresaModel();
      
  
    //   $this->itemModel = new ItemCuentaModel();
    //   $this->billeteModel = new BilleteModel();
    $this->view = new inscripcionesView();

     if(!isset($_REQUEST['opcion'])|| $_REQUEST['opcion']=='formularioInscripcion' )
        {
            $this->formularioInscripcion();
        }

     if($_REQUEST['opcion']=='verInscritos')
        {
          // die('llego aca');
            $this->view->verInscritos();
        }
     if($_REQUEST['opcion']=='verPdfInscripcion')
        {
          // die('llego aca');
            $this->view->verInscritos();
        }

     if($_REQUEST['opcion']=='registrarInscripcion')
        {

            // $this->formularioInscripcion();
            // $this->clienteModel->registrarInscripcion($_REQUEST);
            // $body='Gracias por confiar en Esgrima Cid';
            //  new EnviarCorreoPhpMailer($_REQUEST['email'],$body);
            //  $infoCorreo = $this->CorreoModel->traerInfoConfigCorreo();
            //   $infoEmpresa = $this->EmpresaModel->traerInfoEmpresa(); 
              // $email = $infoEmpresa['correoEnviarInfo'];
            $body ='¡Bienvenido/a a la Academia Esgrima Cid!  <br>
            Tu aventura ha comenzado<br>
            '.$_REQUEST["nombre"].' '.$_REQUEST["apellidos"].' <br>
            En nombre de todo el equipo de la Academia de Esgrima Cid, te damos la más sincera bienvenida! <br>
            Estamos emocionados de que hayas elegido unirte a nuestra familia de esgrimistas. 
            Prepárate para descubrir un deporte que combina el arte, la estrategia y la disciplina en cada asalto.
            ';
            // Estimado/a , <br>   
            // 
            // Estimado/a '.$_REQUEST['nombre'].' '.$_REQUEST['apellidos'].', <br>   
            
            // ¡En nombre de todo el equipo de la Academia de Esgrima Cid, te damos la más sincera bienvenida! <br>
            // Estamos emocionados de que hayas elegido unirte a nuestra familia de esgrimistas. 
            // Prepárate para descubrir un deporte que combina el arte, la estrategia y la disciplina en cada asalto.
            // $body="cuerpo del mansaje";

             $this->enviarCorreo = new EnviarCorreoPhpMailer($_REQUEST['email'],$body);

             $this->formularioInscripcion();
        }

      
       
  }

  public function formularioInscripcion()
  {
     $this->view->formularioInscripcion();
  }


}