<?php
ob_start();
session_start();
session_regenerate_id(true);

include "carrito.php";
include "db_config/conexion.php";
require 'libreria/vendor/autoload.php';

use Dompdf\Dompdf;

if ($_POST && isset($_SESSION['AGREGAR'])) {
    $cliente = $_POST['cliente'];
    $SID = session_id();
    
    $sql = $conn->prepare("INSERT INTO ventas (cliente, codigo_factura, fecha, total) VALUES (?, ?, NOW(), ?)");
    $total = array_reduce($_SESSION['AGREGAR'], function($carry, $item) {
        return $carry + ($item['cantidad'] * $item['precio']);
    }, 0);
    $sql->bind_param("ssd", $cliente, $SID, $total);
    $sql->execute();
    $id_venta = $conn->insert_id;

    foreach ($_SESSION['AGREGAR'] as $producto) {
        $subtotal = $producto['cantidad'] * $producto['precio'];
        $sql = $conn->prepare("INSERT INTO facturas (cliente, producto, id_venta, cantidad, precio, total) VALUES (?, ?, ?, ?, ?, ?)");
        $sql->bind_param("ssiidd", $cliente, $producto['producto'], $id_venta, $producto['cantidad'], $producto['precio'], $subtotal);
        $sql->execute();
    }

    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <style>
            body { font-family: Arial; font-size: 12px; }
            table { width: 100%; border-collapse: collapse; }
            th, td, tr { border: none; padding: 0px; }
            .text-center { text-align: center; }
            .text-right { text-align: right; }
        </style>
    </head>
    <body>
        <p>****************************************************************************</p>
        <h2 class="text-center">Factura</h2>
        <p>****************************************************************************</p>
        <h2 class="text-center">Informacion</h2>
        
        <p><strong>Compañia:</strong>La Rubia</p>   
        <p><strong>Contacto:</strong>123-456-7890</p>
        <p><strong>Cliente:</strong> '.htmlspecialchars($cliente).'</p>
        <p><strong>Fecha:</strong> '.date('d/m/Y H:i').'</p>
        <p>****************************************************************************</p>
        <h2 class="text-center">Descripcion</h2>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody class="text-center">';

    foreach ($_SESSION['AGREGAR'] as $producto) {
        $subtotal = $producto['cantidad'] * $producto['precio'];
        $html .= '
                <tr>
                    <td>'.htmlspecialchars($producto['producto']).'</td>
                    <td>'.$producto['cantidad'].'</td>
                    <td>$'.number_format($producto['precio'], 2).'</td>
                    <td>$'.number_format($subtotal, 2).'</td>
                </tr>';
    }

    $html .= '  <hr>
                <tr>
                    <td colspan="3" class="text-right"><strong>Total</strong></td>
                    <td><strong>$'.number_format($total, 2).'</strong></td>
                </tr>
            </tbody>
        </table>
        <p>****************************************************************************</p>
        <h2 class="text-center">Gracias por su compra</h2>
        <p>****************************************************************************</p>
    </body>
    </html>';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A5', 'portrait');
    $dompdf->render();
    
    unset($_SESSION['AGREGAR']);
    ob_end_clean();
    $dompdf->stream("factura_$cliente.pdf", ['Attachment' => false]);
    exit;
}
?>


