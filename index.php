<?php
session_start();


$conexion = new mysqli("localhost", "root", "", "inventario_bar");
if ($conexion->connect_error) die("Error: " . $conexion->connect_error);


$error_login = "";
$productos = [];

if (isset($_POST['accion']) && $_POST['accion'] == 'login') {
    $usuario = $_POST['usuario'];
    $password = $_POST['password']; // Recuerda: en real debes usar hash
    
    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND password = '$password'";
    $res = $conexion->query($sql);

    if ($res->num_rows > 0) {
        $_SESSION['usuario'] = $usuario;
        header("Location: index.php");
        exit();
    } else {
        $error_login = "Datos incorrectos";
    }
}


if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}


if (isset($_SESSION['usuario'])) {
    

    if (isset($_POST['accion']) && $_POST['accion'] == 'agregar') {
        $n = $_POST['nombre']; $t = $_POST['tipo']; $f = $_POST['fecha'];
        if ($n && $t && $f) $conexion->query("INSERT INTO productos (nombre, tipo, fecha) VALUES ('$n', '$t', '$f')");
        header("Location: index.php"); exit(); // Recargar para limpiar POST
    }


    if (isset($_POST['accion']) && $_POST['accion'] == 'eliminar') {
        if (isset($_POST['seleccionar'])) {
            foreach ($_POST['seleccionar'] as $id) {
                $conexion->query("DELETE FROM productos WHERE id = $id");
            }
        }
        header("Location: index.php"); exit();
    }


    if (isset($_POST['accion']) && $_POST['accion'] == 'modificar') {
        if (isset($_POST['seleccionar']) && count($_POST['seleccionar']) == 1) {
            $id = $_POST['seleccionar'][0];
            $n = $_POST['nombre']; $t = $_POST['tipo']; $f = $_POST['fecha'];
            
            if ($n) $conexion->query("UPDATE productos SET nombre='$n' WHERE id=$id");
            if ($t) $conexion->query("UPDATE productos SET tipo='$t' WHERE id=$id");
            if ($f) $conexion->query("UPDATE productos SET fecha='$f' WHERE id=$id");
        }
        header("Location: index.php"); exit();
    }


    $res = $conexion->query("SELECT * FROM productos");
    $productos = $res->fetch_all(MYSQLI_ASSOC);


    include 'inventario.html';

} else {

    include 'login.html';
}
?>