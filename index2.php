<?php 
    include "header.php";
    include "db_config/conexion.php";
    include "agregar.php";
    $sql = "SELECT * FROM productos";
    $resultado = $conn->query($sql);
?>

<div class="card-container">
  
    <?php while ($datos = $resultado->fetch_assoc()) {?>
        <div class="card">
            <img src="<?= $datos['img']?>" alt="Articulo" class="card-img-top">
            <div class="card-body">
                <h5><?= $datos['producto']?></h5>
                <p>$<?= $datos['precio']?></p>
                <form action="index2.php" method="post" class="form-articulos">
                    <input type="hidden" name="id" id="id" value="<?= $datos['id_productos']?>" >
                    <input type="hidden" name="producto" id="producto" value="<?= $datos['producto']?>" >
                    <input type="hidden" name="precio" id="precio" value="<?= $datos['precio']?>" >
                    <p>Cantidad:<input type="number" class="cantidad-input  ms-2" id="cantidad" value="1" name="cantidad" required> </p>
                    <button type="submit" class="btn btn-warning" name="btnAccion" value="agregar">Agregar al carrito</button>
                </form>
            </div>
        </div>
    <?php
        }
    ?>
</div>



<?php include "footer.php";?>