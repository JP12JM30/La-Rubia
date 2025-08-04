<?php 
    include "header.php"; 
    include "db_config/conexion.php";


?>

<div class="d-flex">
    <form action="" method="post" enctype="multipart/form-data">
        <h3>Nuevo Producto</h3>
        <hr>
        <?php 
            if (isset($_POST['btnAgregar'])) {
                if (isset($_POST['producto']) && isset($_POST['precio']) && isset($_FILES['img']) && $_FILES['img']['error'] == 0) {

                    $producto = $_POST['producto'];
                    $precio = $_POST['precio'];

                    $directorio = "uploads/";
                    if (!is_dir($directorio)) {
                        mkdir($directorio, 0755, true);
                    }

                    $nombreArchivo = basename($_FILES['img']["name"]);
                    $rutaArchivo = $directorio . time() . "_" . $nombreArchivo;
                    $tipoArchivo = strtolower(pathinfo($rutaArchivo, PATHINFO_EXTENSION));
                    $pesoMaximo = 2 * 1024 * 1024; 

                    $formatosPermitidos = ["jpg", "jpeg", "png", "gif"];

                    if (!in_array($tipoArchivo, $formatosPermitidos)) {
                        echo "<div class='alert alert-warning'>Formato no permitido. Usa JPG, PNG o GIF.</div>";
                    } elseif ($_FILES["img"]["size"] > $pesoMaximo) {
                        echo "<div class='alert alert-warning'>El archivo excede el tamaño máximo permitido de 2MB.</div>";
                    }elseif (move_uploaded_file($_FILES["img"]["tmp_name"], $rutaArchivo)) {

                        $sql = $conn->prepare("INSERT INTO productos(producto, precio, img) VALUES(?,?,?)");
                        $sql->bind_param("sss", $producto, $precio,$rutaArchivo );

                        if ($sql->execute()) {
                            echo "<div class='alert alert-success'>Producto agregado correctamente</div>";
                        } else {
                            echo "<div class='alert alert-danger'>No se guardo el producto</div>";
                        }
                    } else {
                        echo "<div class='alert alert-danger'>Error al subir la imagen</div>";
                    }
                    
                } else {
                    echo "<div class='alert alert-warning'>Todos los datos son requeridos</div>";
                }
                
            }
        
        ?>
        
        <div class="mb-3">
            <label class="label-form" for="producto">Producto</lable>
            <input type="text" class="form-control" name="producto" placeholder="Producto" required>
        </div>
        <div class="mb-3">
            <label class="label-form" for="precio">Precio</lable>
            <input type="text" class="form-control" name="precio" placeholder="$0.00" required>
        </div>
        <div class="mb-5">
            <label class="label-form" for="imagen">Imagen</lable>
            <input type="file" class="form-control" name="img" accept="image/*" required>
        </div>
        <button type="submit" class="btn btn-warning w-100 mb-3" name="btnAgregar">Agregar</button>
    </form>

    <div class="container2">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Producto</th>
                    <th scope="col">Precio</th>
                    <th scope="col">Acción</th>
                </tr>
            </thead>
            <?php 
                $sql = "SELECT * FROM productos";
                $resultado = $conn->query($sql);
            ?>
            <tbody>
            <?php 
                while($datos = $resultado->fetch_assoc()) { ?>

                
                <tr>
                    <th scope="row"><?= $datos['id_productos']?></th>
                    <td><?= $datos['producto']?></td>
                    <td>$<?= $datos['precio']?></td>
                    <td> <a href="delete.php" class="btn btn-danger">Eliminar</a></td>
                </tr>
            
            <?php
                } 
            ?>
            
        </table>
    </div>
</div>


<?php include "footer.php"; ?>