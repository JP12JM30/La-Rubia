<?php
    $mensaje = "";

    if(isset($_POST['btnAccion'])){

        switch($_POST['btnAccion']){

            case 'agregar':

                if($_POST['id']){
                    $id = $_POST['id'];
                    $mensaje.= "Ok ID" . $id;
                }else{
                    $mensaje.= "ID incorrecto" . $id;
                }
                if ($_POST['producto']) {
                    $producto = $_POST['producto'];
                    $mensaje.= "Ok Producto" . $producto;
                    } else {
                        $mensaje.= "Ups algoe anda mal" . $producto;
                    }if ($_POST['precio']) {
                        $precio = $_POST['precio'];
                        $mensaje.= "Ok Precio" . $precio;
                    } else {
                        $mensaje.= "Ups algoe anda mal" . $precio;
                    }if ($_POST['cantidad']) {
                        $cantidad= $_POST['cantidad'];
                        $mensaje.= "Ok Cantidad" . $cantidad;
                    } else {
                        $mensaje.= "Ups algoe anda mal" . $cantidad;
                    }
                
                if(!isset($_SESSION['AGREGAR'])){

                    $item = array(
                        'id' => $id,
                        'producto' => $producto,
                        'precio' => $precio,
                        'cantidad' => $cantidad
                    );
                    $_SESSION['AGREGAR'][0] = $item;
                }else{
                    $NumerosProductos = count($_SESSION['AGREGAR']);

                    $item = array(
                        'id' => $id,
                        'producto' => $producto,
                        'precio' => $precio,
                        'cantidad' => $cantidad
                    );
                    $_SESSION['AGREGAR'][$NumerosProductos] = $item;
                    
                }
                header("Location: index2.php");
                exit;
            break;

            case 'Eliminar':

                if($_POST['id']){
                    $id = $_POST['id'];
                    foreach ($_SESSION['AGREGAR'] as $indice => $producto) {
                        if ($producto['id'] == $id) {
                            unset($_SESSION['AGREGAR'][$indice]);
                        }
                    }
                        
                    
                }else{
                    $mensaje.= "ID incorrecto" . $id;
                }
                
            break;


        }

        

    }
    


    
  
?>
