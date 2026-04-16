<?php
include 'crud.php';
include 'header.php';

$id=$_GET['id'];
$crud = new Crud ();
$dato = $crud->mostrarUpdate($id);


  
?>
<form action="update.php" method="post">
    <div class="container mt-5 border shadow p-4" style="width: 350px;">
        <div class="row">
            <div class="col">
                <label>Nombre</label><br>
                <input type="hidden" name="id" value="<?php echo $id; ?>"> 
                <input type="text" name="nombre" value="<?php echo $dato['nombre']; ?>" ><br>
                <button class="btn btn-outline-warning mt-3">actualizar</button>
                <a href="index.php" class="btn btn-outline-success mt-3">Volver</a>
            </div>
        </div>
    </div>

</form>
