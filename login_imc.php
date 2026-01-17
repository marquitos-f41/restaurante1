<?php
include("conexion_imc.php");

$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

$consulta = "SELECT * FROM usuarios WHERE usuario='$usuario' AND contrasena='$contrasena'";
$resultado = mysqli_query($conexion, $consulta);

if (mysqli_num_rows($resultado) > 0) {
    echo "<script>alert('Bienvenido al Sistema de IMC'); window.location='menu_imc.html';</script>";
} else {
    echo "<script>alert('Usuario o contraseña incorrectos'); window.location='index_imc.html';</script>";
}

mysqli_close($conexion);
?>