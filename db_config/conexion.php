<?php 
    $server = "localhost";
    $user = "root";
    $pass = "";
    $db = "la_rubia_db";

    $conn = new mysqli($server, $user, $pass, $db);
    if ($conn->connect_errno) {
        echo "Conexion fallida" . $conn->connect_error;
    }

?>