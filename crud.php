<?php
    include 'controller/conexion.php';
    class Crud extends Conexion{
        public function guardar ($nombre){
            $conexion =parent::conectar();
            $sql ="INSERT INTO t_nombre                                 
                    (nombre) VALUES ('$nombre')";
            $respuesta=mysqli_query($conexion,$sql);  
            return $respuesta;      
        }  

        public function mostrar(){
            $conexion =parent::conectar();
            $sql="SELECT*FROM t_nombre";
            $respuesta=mysqli_query($conexion,$sql);
            return mysqli_fetch_all(
                $respuesta,
                MYSQLI_ASSOC
            );
        }

        public function eliminar($id){
            $conexion =parent::conectar();
            $sql="DELETE FROM t_nombre WHERE id=$id ";
            $respuesta=mysqli_query($conexion,$sql);
            return $respuesta;                                                                                                  ;     
        }

        public function actualizar($id, $nombre){
            $conexion = parent::conectar();
            $sql = "UPDATE t_nombre SET nombre='$nombre' WHERE id=$id ";
            $respuesta = mysqli_query($conexion, $sql);
            return $respuesta;
        }
        
        public function mostrarUpdate($id){
            $conexion =parent::conectar();
            $sql="SELECT*FROM t_nombre WHERE id=$id ";
            $respuesta=mysqli_query($conexion,$sql);
            return mysqli_fetch_assoc(
                $respuesta
            );
        }


    }
?>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              