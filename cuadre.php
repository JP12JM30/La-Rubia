<?php 
    include "header.php";
    include "db_config/conexion.php";

?>
<div
    class="table-responsive"
>
    <table
        class="table mt-3"
    >
        <thead>
            <tr>
                <th scope="col">No.Factura</th>
                <th scope="col">Cliente</th>
                <th scope="col"> Código Factura</th>
                <th scope="col"> Fecha</th>
                <th scope="col"> Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $sql = "SELECT * FROM ventas";
                $resultado = $conn->query($sql);

                $total = 0;
            ?>
            <?php while ($datos = $resultado->fetch_assoc()) { ?>
                <tr class="">
                    <td scope="row">REC-<?= $datos['id_venta']?></td>
                    <td><?= $datos['cliente']?></td>
                    <td><?= $datos['codigo_factura']?></td>
                    <td><?= $datos['fecha']?></td>
                    <td><?= $datos['total']?></td>
                </tr>
                <?php $total = $total + ($datos['total']) ;?>
            <?php } ?>
            <tr>
                <td colspan="3" align="right"><h3>Total:</h3></td>
                <td align="right"><h3><?php echo number_format($total, 2)?></h3></td>
                <td></td>
            </tr>
        </tbody>
    </table>
</div>



<?php 
    include "footer.php";
?>