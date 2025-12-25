<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "librerias.php"?>
 
    <title>Registro de estudiantes</title>
</head>
<body>
 
    <div class="container">
       <br>
     
       <!-- division para el titulo  -->
      <div class="row">
        <div class="col-md-12">
            <div class="alert alert-primary text-center" role="alert">
             REGISTRO DE ESTUDAINTES
            </div>
        </div>   
      </div> 

      <!-- division del boton para agregar peliculas -->
      <div class="row">
       <div class="col-md-10"></div> 
       <div class="col-md-2"> <button type="button" class="btn btn-primary" onclick="Modalagregar();">
        Agregar Estudiante
       </button> </div>   
          
      </div>
     
      <div class="row">
       <div class="col-md-12">

       <table class="table table-hover">
          <thead>
            <th>Id</th>
            <th>Identidad</th>
            <th>Nombre</th>
            <th>Apellidos</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Estado</th>
           </thead>
         <tbody>
            <tr>
              <td>1</td>
              <td>100123456</td>          
              <td>José Luis</td> 
              <td>Lopez Medina</td> 
              <td>Calle 78 # 45-88</td> 
              <td>36562533</td> 
              <td>josemedina123@gmail.com</td>
              <td>Activo</td>              
            </tr>
         </tbody>
      </table>
      </div>
      </div>
    </div>    
</body>

<!-- formulario modal para agregar estudiantes -->
<div class="modal fade" id="frmagregar" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Agregar Estudiante</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="container">
           <div class="row">
             <div class="col-md-12">
               <label for="identidad" class="form-label">Identidad</label>
               <input type="text" class="form-control" id="identidad">
             </div>
           </div> 

            <div class="row">
             <div class="col-md-12">
               <label for="nombre" class="form-label">Nombre</label>
               <input type="text" class="form-control" id="nombre">
             </div>
           </div> 

             <div class="row">
             <div class="col-md-12">
               <label for="direccion" class="form-label">Dirección</label>
               <input type="text" class="form-control" id="direccion">
             </div>
           </div> 

            <div class="row">
             <div class="col-md-12">
               <label for="telefono" class="form-label">Teléfono</label>
               <input type="text" class="form-control" id="telefono">
             </div>
           </div> 

            <div class="row">
             <div class="col-md-12">
               <label for="email" class="form-label">Email</label>
               <input type="text" class="form-control" id="email">
             </div>
           </div> 

             <div class="row">
             <div class="col-md-12">
               <label for="estado" class="form-label">Estado</label>
               <select name="estado" id="estado" class="form-control" >
                <option value="">Seleccione</option>
                <option value="on">Activo</option>
                <option value="off">Inactivo</option> 
               </select>
             </div>
           </div> 
          

        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" onclick="RegistarEstudiante();">Guardar</button>
      </div>
    </div>
  </div>
</div>
</html>
   <script src="Js/funciones.js"></script>