<?php
$ruta = dirname(dirname(dirname(__FILE__)));
// die($ruta); 
// require_once($ruta.'/grupos/views/gruposView.php');
require_once($ruta.'/clientes/models/ClienteModel.php');

class inscripcionesView
{
    // protected $grupoView;
    protected $model;

    public function __construct()
    {
        // $this->grupoView = new gruposView();
        $this->model = new ClienteModel();
    }


    public function formularioInscripcion()
    {
      ?>
      <!DOCTYPE html>
      <html lang="en">
      <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
           <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
      </head>
      <body>
        
     
      <div class="mt-2 row offset-1" id="divPrincipalInscripciones">
          <div class="col-lg-8 row">
            <button class="btn btn-primary" onclick ="valoresPruebas();">ValoresPruebas</button>
            <img class="mb-3" src ="../logos/logoformulario.png">
            <div class="mt-2">
               
            </div>
            <p class="fs-3 text-center"> <button class="btn btn-primary" onclick="verInscritos();">Ver Inscritos </button> INSCRIPCIÓN DEPORTISTA</p>
                <div class="col-lg-6">
                    <label>Nombre:</label>
                    <input type="text"  id="nombre" class="form-control">
                </div>
                <div class="col-lg-6">
                    <label>Apellidos:</label>
                    <input type="text"  id="apellidos" class="form-control">
                </div>
                <div class="mt-2 row">
                    <div class="col-lg-3">
                        <label>Fecha Nacimiento:</label>
                        <input type="date"  id="fechanacimiento" class="form-control">
                    </div>
                    <div class="col-lg-3">
                        <label>Movil:</label>
                        <input type="text"  id="movil" class="form-control">
                    </div>
                    <div class="col-lg-6">
                        <label>Email:</label>
                        <input type="text"  id="email" class="form-control">
                    </div>

                </div>
                <div class="mt-3 row">
                    <div class="col-lg-6">
                        <label>Nacionalidad:</label>
                        <input type="text"  id="nacionalidad" class="form-control">
                    </div>
                    <div class="col-lg-3">
                        <label>Dni:</label>
                        <input type="text"  id="dni" class="form-control">
                    </div>
                    <div class="col-lg-3">
                        <label>Pasaporte:</label>
                        <input type="text"  id="pasaporte" class="form-control">
                    </div>
                </div>
                <div class="row mt-3">
                     <div class="col-lg-9">
                        <label>Nombre apellidos (Padre/Madre/Tutor):</label>
                        <input type="text"  id="tutor" class="form-control">
                    </div>
                    <div class="col-lg-3">
                        <label>DNI/NIE//Pasaporte:</label>
                        <input type="text"  id="dniTutor" class="form-control">
                    </div>
                </div> 
                  <div class="row mt-3">    
                     <div class="col-lg-6">
                        <label>Direccion:</label>
                        <input type="text"  id="direccion" class="form-control">
                    </div>
                    <div class="col-lg-2">
                        <label>Poblacion:</label>
                        <input type="text"  id="poblacion" class="form-control">
                    </div>
                    <div class="col-lg-2">
                        <label>CP:</label>
                        <input type="text"  id="cp" class="form-control">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-lg-10">
                        <label>No Cuenta:</label>
                        ES__<input type="text"  id="nocuenta" class="form-control">
                    </div>
                    
                </div>
                <div class="mt-3">
                        <p class="text-justify">Las cuotas se pagan durante todo el año, se paga por lo que se tiene y ofrece, no pagas más por venir más, ni menos por
venir menos, el club permanece abierto todos los meses del año.
Todas las cuotas se renuevan automáticamente, es tu responsabilidad realizar los cambios y gestiones que creas
oportunos, al menos 5 días antes de que acabe el mes.
La baja temporal implica incremento de cuota de 10 euros al mes.</p>
                </div>
                <div class="mt-3">
                    <button class="btn btn-primary w-100" onclick ="registrarInscripcion();">Registrar</button>
                </div>

          </div>   
      </div>
       </body>
      </html>
      <script src="../inscripciones/js/inscripciones.js"></script>
      <?php
    }
    
    public function verInscritos()
    {
        $inscritos= $this->model->traerInscritos();
      
            ?>
            <div class="mt-2 row">
                <div class="col-lg-8 offset-1">
                    <img class="mb-3" src ="../logos/logoformulario.png">
                </div>
                <div class="col-lg-7 offset-1">
                <button class="btn btn-primary w-50" onclick="formularioInscripcion();">Formulario Inscripcion </button>
          
                    <table class="table">
                        <thead>
                            <tr>
                                <th>NOMBRE</th>
                                <th>FECHA NACIMIENTO</th>
                                <th>Pdf_Inscripcion</th>
                                <!-- <th>DIRECCION</th>
                                <th>EMAIL</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // $diagnostico['id'] = 1;
                                foreach($inscritos as $cli){
                                    echo '<tr>';
                                    echo '<td>'.$cli['nombre'].' '.$cli['nombre'].'</td>';
                                    echo '<td>'.$cli['fechanacimiento'].'</td>';
                                     echo '<td><a href="../inscripciones/pdf/ordenPdf3.php?id='.$cli['idcliente'].'" target="_blank" >PDF</a></td>';
                                    //  echo '<td><a href="../inscripciones/pdf/pruebaPdf.php?id='.$cli['idcliente'].'" target="_blank" >PDF</a></td>';
                                    //  echo '<td><button onclick="verPdfInscripcion('.$cli['idcliente'].');">Pdf</button></td>';
                                    echo '</tr>';
                                }
                                ?>
                        </tbody>
                    </table>
                   </div>  
                </div>
            <?php
    }

}