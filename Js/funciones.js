function Modalagregar() {
  $("#frmagregar").modal("show"); //llamar el modal de lectura de la camra
}

//funcion para registrar estudiantes
function RegistarEstudiante(){
   let identidad = document.getElementById("identidad").value;
   let nombre = document.getElementById("nombre").value;
   let direccion = document.getElementById("direccion").value;
   let telefono = document.getElementById("telefono").value;
   let estado = document.getElementById("estado").value;
   let email = document.getElementById("email").value;

   if (identidad.length==0){
     toastr.error("Debe ingresar el numero de identidad");
   }else if (nombre.length==0){
     toastr.error("Debe ingresar el nombre");
   }else if (direccion.length==0){
     toastr.error("Debe ingresar la dirección");
   }else if (telefono.length==0){
     toastr.error("Debe ingresar el teléfono");
   }else if (email.length==0){
     toastr.error("Debe ingresar el email");
    }else if (estado.length==0){
     toastr.error("Debe seleccionar el estado");
    }else{
     
        $.ajax({
        url: "Manzana/Estudiante/RegistraEstudiante",
        type: "POST",
        data:{'identidad':identidad,
              'nombre':nombre,
              'direccion':direccion,
              'telefono':telefono,
              'email':email,
              'estado':estado},
        dataType: "JSON",
        success: function (json) {
            if (json.success == true) {
                toastr.success(json.mensaje);               
            } else {
             toastr.error(json.mensaje); 
            }
        },
    });
}
}