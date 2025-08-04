<?php 
$server = "localhost";
$user = "root";
$pass = "";
$db = "la_rubia_db";

//Conectarse sin base de datos para crearla
$conn = new mysqli($server, $user, $pass);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Crear la base de datos
$sql = "CREATE DATABASE IF NOT EXISTS `$db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish2_ci;";
if ($conn->query($sql) !== TRUE) {
    die("Error creando la base de datos: " . $conn->error);
}

$conn->close(); 

// Conectar a la base de datos recién creada
$conn = new mysqli($server, $user, $pass, $db);
if ($conn->connect_error) {
    die("Conexión fallida a la base de datos: " . $conn->connect_error);
}

//Crear tabla `facturas`
$sql = "CREATE TABLE IF NOT EXISTS `facturas` (
  `id_factura` int(11) NOT NULL AUTO_INCREMENT,
  `cliente` varchar(255) NOT NULL,
  `producto` varchar(255) NOT NULL,
  `id_venta` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(20,2) NOT NULL,
  `total` decimal(60,2) NOT NULL,
  PRIMARY KEY (`id_factura`),
  KEY `id_venta` (`id_venta`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;";
$conn->query($sql);

//Crear tabla `productos`
$sql = "CREATE TABLE IF NOT EXISTS `productos` (
  `id_productos` int(11) NOT NULL AUTO_INCREMENT,
  `producto` varchar(255) NOT NULL,
  `precio` decimal(20,2) NOT NULL,
  `img` varchar(300) NOT NULL,
  PRIMARY KEY (`id_productos`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;";
$conn->query($sql);

// Insertar datos
$sql = "INSERT INTO `productos` (`id_productos`, `producto`, `precio`, `img`) VALUES
(1, 'Coca Cola', 30.00, 'uploads/1754053489_soda.jpg'),
(2, 'Presidente pq', 150.00, 'uploads/1754059121_fria.jpg'),
(3, 'Empanada', 35.00, 'uploads/1754237519_empanada.jpg')
ON DUPLICATE KEY UPDATE producto=VALUES(producto);";
$conn->query($sql);

//Crear tabla `ventas`
$sql = "CREATE TABLE IF NOT EXISTS `ventas` (
  `id_venta` int(11) NOT NULL AUTO_INCREMENT,
  `cliente` varchar(255) NOT NULL,
  `codigo_factura` varchar(255) NOT NULL,
  `fecha` datetime NOT NULL,
  `total` decimal(60,2) NOT NULL,
  PRIMARY KEY (`id_venta`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;";
$conn->query($sql);

echo "Instalación completa.";
$conn->close();
?>
``
