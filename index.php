<?php
    include 'header.php';
    include 'crud.php';   
?>
<!-- <link rel="stylesheet" href="public/css/main.css"> -->
<body>   
    <form action="guardar.php" method="post">
        <div class="container">
            <div class="row">
            <h2 class="mt-5">Hola, es un crud de php orientado a objetos</h2>
                <div class="col">
                    <label>Nombre</label><br>
                    <input type="text" name="nombre"><br>
                    <button class="btn btn-outline-warning mt-3">Enviar</button>
                </div>
            </div>
        </div>
    </form>
</body>
</html>

<div class="container mt-5 border shadow p-4" style="width: 350px;">
    <div class="row">
        <div class="col">
            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre</th>
                        <th>Editar</th>
                        <th>Eliminar</th>
                    </tr>
                </thead>

                <?php
                $crud = new Crud ();
                $datos=$crud->mostrar();
                foreach ($datos as $dato): 
                    $id=$dato['id'];
                ?>
                <tbody>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td> <?php echo $dato['nombre'];  ?> </td>
                        <td><a href="actualizar.php?id='<?php echo $id;?>'" class="btn btn-warning">Editar</a></td>
                        <td><a href="eliminar.php?id='<?php echo $id;?>'" class="btn btn-danger">x</a></td>
                    </tr>
                </tbody>

                <?php
                endforeach;
                ?>
            </table>
        </div>
    </div>
</div>



