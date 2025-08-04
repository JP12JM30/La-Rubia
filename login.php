<?php
    $mensaje = "";
    if (empty($_POST['user']) || empty($_POST['pass'])) {
        header('Location: index.html');
        exit();
    }

    $usuarios_validos = [
        'demo' => 'tareafacil25'
    ];

    $usuario = $_POST['user'];
    $contrasena = $_POST['pass'];


    if (isset($usuarios_validos[$usuario]) && $usuarios_validos[$usuario] === $contrasena) {
        session_start();
        $_SESSION['usuario'] = $usuario;
        
        header('Location: index2.php');
        exit();
    } else {
        echo "<div class='alert alert-danger'>Usuario o Contraseña incorreta</div>";
        
        exit();
    }
?>