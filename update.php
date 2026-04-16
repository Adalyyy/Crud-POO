<?php
include 'crud.php';
$id=$_POST['id'];
$nombre=$_POST['nombre'];
$crud=new Crud();
if($crud->actualizar($id, $nombre)){
    header("location: index.php");
}else{
    "No se puede actualizar";
 }

?>