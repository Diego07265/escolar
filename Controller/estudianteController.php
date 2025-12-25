<?php
session_start();
require('../Modelo/Estudiante.php');
header('content-type: application/json; charset=utf-8');
$es = new Estudiante();

if (isset($_GET['case'])) {
  $case = $_GET['case'];
}


//fin variables de recuperar cuenta

switch ($case) {
  
 case 'RegistraEstudiante':
    if (isset($_POST['identidad'])){   $identidad = $_POST['identidad'];}
    if (isset($_POST['nombre'])){      $nombre = $_POST['nombre'];}
    if (isset($_POST['direccion'])){   $direccion = $_POST['direccion'];}
    if (isset($_POST['telefono'])){    $telefono = $_POST['telefono'];}
    if (isset($_POST['email'])){       $email = $_POST['email'];}
    if (isset($_POST['estado'])){      $estado = $_POST['estado'];}
    
    $sql=$es->RegistraEstudiante($identidad,$nombre,$direccion,$telefono,$email,$estado);

    if($sql){
    $json= json_encode(array("success"=>true,"mensaje"=>"Registro exitoso"));
    }else{
  $json= json_encode(array("success"=>false,"mensaje"=>"Registro no pudo ser almacenado"));
    }
   break;

}
echo $json;
?>
