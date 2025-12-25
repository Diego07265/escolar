<?php
require_once '../Config/PDOconn.php';

Class Estudiante extends db {
  

    //funcion para el registro de los estudiantes
    public function RegistraEstudiante($identidad, $nombre, $direccion, $telefono, $email, $estado){
     $sql ="INSERT INTO estudiante (identidad, nombre, direccion, telefono, email, estado)VALUES (:identidad,
                                                                                        :nombre,
                                                                                        :direccion,
                                                                                        :telefono, 
                                                                                        :email, 
                                                                                        :estado)";
        $params=array(':identidad'=>$identidad,
                     ':nombre'=>$nombre,
                     ':direccion'=>$direccion,
                     ':telefono'=>$telefono,
                     ':email'=>$email,
                     ':estado'=>$estado);
        $res=$this->query($sql,$params);
        return $res;
    }

    //funcion para actualizar los datos del estudainte

    function ActualizaEstudiante(){

    }
  
    //function para cambiar estado del estudiante
    function cambiarEstado(){
        
    }

}

?>