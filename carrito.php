<?php
    include "header.php";
    include "agregar.php";

    if (isset($_GET['vaciar']) && $_GET['vaciar'] === 'true') {
        unset($_SESSION['AGREGAR']);
        header("Location: carrito.php");
        exit;
    }
?>
<div class="container me-5 mb-4">
    <div class="carrito">
        <h3 class="titulo-carrito">Resumen de la compra</h3>
        <?php if(!empty($_SESSION['AGREGAR'])) { ?>
        
            <table class="table">
                <tr>
                    <form action="pagar.php" method="post" class="d-flex g-3 ms-4">
                        <div class="form-group">
                            <label for="inputPassword2" class="visually-hidden g-4">Cliente</label>
                            <input type="text" class="form-control" id="inputPassword2" placeholder="Código del cliente" name="cliente" required>
                        </div>
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary" name="btnFacturar" value="$_SESSION['AGREGAR']">Facturar</button>
                        </div>
                        <div class="btnVaciar">
                            <a href="carrito.php?vaciar=true" class="btn btn-danger">Vaciar Carrito</a>
                        </div>
                    </form>
                   
                </tr>
                <thead>
                    <tr>
                        <th scope="col">Producto</th>
                        <th scope="col">Cantidad</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Total</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $total = 0;?>
                    <?php foreach ($_SESSION['AGREGAR'] as $indice => $producto) {?>
                        <tr>
                            <td> <?php echo $producto['producto']?> </td>
                            <td><?php echo $producto['cantidad']?></td>
                            <td><?php echo $producto['precio']?></td>
                            <td><?php echo number_format($producto['cantidad'] * $producto['precio'], 2)?></td>
                            <td>
                                <form action="" method="post" class="formdelete">
                                    <input type="hidden" name="id" id="id" value="<?php echo $producto['id']?>">
                                    <button class="btn btn-danger" type="submit" name="btnAccion" value="Eliminar">Eliminar</button>
                                </form> 
                                
                            </td>
                        </tr>
                        <?php $total = $total + ($producto['cantidad'] * $producto['precio']) ;?>
                    <?php } ?>

                    <tr>
                        <td colspan="3" align="right"><h3>Total:</h3></td>
                        <td align="right"><h3><?php echo number_format($total, 2)?></h3></td>
                        <td></td>
                    </tr>

                            
                            
                    
                    
                </tbody>
            </table>
        
            
    </div>
    <?php } else {?>
        <div class="alert alert-success">
            No hay articulos en el carrito
        </div>
    <?php }?>


</div>

<?php
    include "footer.php"
?>
