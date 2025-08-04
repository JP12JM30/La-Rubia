<?php
    if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <title>La Rubia</title>
        <link rel="stylesheet" href="style.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Mea+Culpa&display=swap" rel="stylesheet">
    </head>
    <body>
        <nav class="navbar">
            <div class="container-fluid">
                <a href="index2.php" class="title">La Rubia</a>
                <div class="options d-flex">
                    <ul class="navbar-options">
                        <li>
                            <a href="administrar.php" class="admin">Administrar</a>
                        </li>
                        <li>
                            <a href="cuadre.php" class="admin">Cuadre</a>
                        </li>
                        <li>
                            <a href="index.php" class="admin">Logout</a>
                        </li>
                        <div class="vr"></div>
                        <li class="nav-item">
                            <a href="carrito.php" class="carrito-brand">
                                <img src="img/carrito.png" alt="carrito" class="logo-carrito">
                                (<?php  echo (empty($_SESSION['AGREGAR']))?0:count($_SESSION['AGREGAR']); ?>)
                            </a>
                        </li>
                        
                    </ul>
                </div>
            </div>

        </nav>
        
   