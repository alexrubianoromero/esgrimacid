   
   function valoresPruebas()
   {
           document.getElementById("nombre").value='Alex';
           document.getElementById("apellidos").value='Rubiano';
           document.getElementById("fechanacimiento").value='2025-02-10';
            document.getElementById("movil").value='624343906';
            document.getElementById("email").value='alexrubianoromero@gmail.com';
            document.getElementById("nacionalidad").value='Colombia';
            document.getElementById("dni").value='12345678B';
             document.getElementById("pasaporte").value='bd7300004';
            document.getElementById("tutor").value='Pedro maria landinez';
             document.getElementById("dniTutor").value='246810';
             document.getElementById("direccion").value='barriada juan ';
             document.getElementById("poblacion").value='poblacion';
            document.getElementById("cp").value='09001';
             document.getElementById("nocuenta").value='123456789101112131415';
   }
   
   function registrarInscripcion()
    {
        var valida = verificarInfoRegistro();
        if(valida)
        {

            // alert('realizar inscripcion'); 
             var nombre =  document.getElementById("nombre").value;
             var apellidos =  document.getElementById("apellidos").value;
             var fechanacimiento =  document.getElementById("fechanacimiento").value;
             var movil =  document.getElementById("movil").value;
             var email =  document.getElementById("email").value;
             var nacionalidad =  document.getElementById("nacionalidad").value;
             var dni =  document.getElementById("dni").value;
             var pasaporte =  document.getElementById("pasaporte").value;
             var tutor =  document.getElementById("tutor").value;
             var dniTutor =  document.getElementById("dniTutor").value;
             var direccion =  document.getElementById("direccion").value;
             var poblacion =  document.getElementById("poblacion").value;
             var cp =  document.getElementById("cp").value;
             var nocuenta =  document.getElementById("nocuenta").value;
            const http=new XMLHttpRequest();
            const url = '../inscripciones/inscripciones.php';
            http.onreadystatechange = function(){
                if(this.readyState == 4 && this.status ==200){
                    document.getElementById("divPrincipalInscripciones").innerHTML = this.responseText;
                    // document.getElementById("cantidad").focus();
                }
            };
            
            http.open("POST",url);
            http.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            http.send("opcion=registrarInscripcion"
                + "&nombre="+nombre
                + "&apellidos="+apellidos
                + "&fechanacimiento="+fechanacimiento
                + "&movil="+movil
                + "&email="+email
                + "&nacionalidad="+nacionalidad
                + "&dni="+dni
                + "&pasaporte="+pasaporte
                + "&tutor="+tutor
                + "&dniTutor="+dniTutor
                + "&direccion="+direccion
                + "&poblacion="+poblacion
                + "&cp="+cp
                + "&nocuenta="+nocuenta
            );
        }
    }

    
function verInscritos(){
    const http=new XMLHttpRequest();
     const url = '../inscripciones/inscripciones.php';
    http.onreadystatechange = function(){
        if(this.readyState == 4 && this.status ==200){
              console.log(this.responseText);
           document.getElementById("divPrincipalInscripciones").innerHTML  = this.responseText;
        }
    };
    http.open("POST",url);
    http.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    http.send("opcion=verInscritos"
    );
}
function verPdfInscripcion(idCliente){
    const http=new XMLHttpRequest();
     const url = '../inscripciones/inscripciones.php';
    http.onreadystatechange = function(){
        if(this.readyState == 4 && this.status ==200){
              console.log(this.responseText);
        //    document.getElementById("divPrincipalInscripciones").innerHTML  = this.responseText;
		   window.open(this.responseText, '_blank');
        }
    };
    http.open("POST",url);
    http.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    http.send("opcion=verPdfInscripcion"
		   + "&idCliente="+idCliente
    );
}

function abrirResultado() {
    // Abre la página resultado.html en una nueva pestaña
    window.open('resultado.html', '_blank');
}


function formularioInscripcion(){
    const http=new XMLHttpRequest();
     const url = '../inscripciones/inscripciones.php';
    http.onreadystatechange = function(){
        if(this.readyState == 4 && this.status ==200){
              console.log(this.responseText);
           document.getElementById("divPrincipalInscripciones").innerHTML  = this.responseText;
        }
    };
    http.open("POST",url);
    http.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    http.send("opcion=formularioInscripcion"
    );
}


function verificarInfoRegistro()
	{
		    if(document.getElementById("nombre").value == '')
			{
			alert("Digite nombre") ;  
			document.getElementById("nombre").focus();
			return 0;
			}
			if(document.getElementById("apellidos").value == '')
			{
			alert("Digite apellidos") ;  
			document.getElementById("apellidos").focus();
			return 0;
			}
			if(document.getElementById("fechanacimiento").value == '')
			{
			alert("Digite fecha nacimiento") ;  
			document.getElementById("fechanacimiento").focus();
			return 0;
			}
			if(document.getElementById("movil").value == '')
			{
			alert("Digite movil") ;  
			document.getElementById("movil").focus();
			return 0;
			}
			if(document.getElementById("email").value == '')
			{
			alert("Digite email") ;  
			document.getElementById("email").focus();
			return 0;
			}
			if(document.getElementById("nacionalidad").value == '')
			{
			alert("Digite nacionalidad") ;  
			document.getElementById("nacionalidad").focus();
			return 0;
			}
			if(document.getElementById("dni").value == '')
			{
			alert("Digite dni") ;  
			document.getElementById("dni").focus();
			return 0;
			}
			if(document.getElementById("tutor").value == '')
			{
			alert("Digite padre/madre/tutor") ;  
			document.getElementById("tutor").focus();
			return 0;
			}
			if(document.getElementById("dniTutor").value == '')
			{
			alert("Digite dni tutor") ;  
			document.getElementById("dniTutor").focus();
			return 0;
			}
			if(document.getElementById("direccion").value == '')
			{
			alert("Digite direccion") ;  
			document.getElementById("direccion").focus();
			return 0;
			}
			
			if(document.getElementById("poblacion").value == '')
			{
			alert("Digite dni poblacion") ;  
			document.getElementById("poblacion").focus();
			return 0;
			}
			if(document.getElementById("cp").value == '')
			{
			alert("Digite cp") ;  
			document.getElementById("cp").focus();
			return 0;
			}
			if(document.getElementById("nocuenta").value == '')
			{
			alert("Digite no cuenta") ;  
			document.getElementById("nocuenta").focus();
			return 0;
			}
		
			return 1;
	}

