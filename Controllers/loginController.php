<?php 
session_start();

require_once '../Modelos/MySQL.php';


if(isset($_POST['documento'], $_POST['password'])){
$documento = trim($_POST['documento']);
$password = $_POST['password'];


$mysql = new MySQL();

$mysql->conectar();

$consulta = "SELECT*FROM empleados WHERE numero_documento_emple= '$documento' AND estado_emple = 'Activo'";

$resutado = $mysql->efectuarConsulta($consulta);

if($usuario = mysqli_fetch_assoc($resutado)){
 if(password_verify($password, $usuario['pass_emple'])){
 $_SESSION['usuario_id'] = $usuario['id_emple'];
 $_SESSION['nombre'] = $usuario['nombre_emple'];
 $_SESSION['cargo'] = $usuario['cargo_emple'];

header('location: ../dashboard.php');

 $mysql->desconectar();
 exit();
 }
 
}
$mysql->desconectar();
 header('location: ../Vistas/login.php');
exit();
}
else{
$mysql->desconectar();
 header('location: ../Vistas/login.php');
exit();  
}
 ?>