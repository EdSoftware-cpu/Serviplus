<?php
session_start();
// funcion agregar empleado

require_once '../Modelos/MySQL.php';

$mysql = new MySQL();

$mysql->conectar();


if($_SERVER["REQUEST_METHOD"]=== "POST"){
    $id = $_POST['id'];
    if(isset($_POST["nombre"]) && !empty(trim($_POST["nombre"]))){
        $nombreEmple = filter_var($_POST["nombre"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }
  
    if(isset($_POST["numdoc"]) && !empty(trim($_POST["numdoc"]))){
       $numdocEmple = filter_var($_POST["numdoc"], FILTER_SANITIZE_NUMBER_INT); 

    }
    if(isset($_POST["cargo"]) && !empty(trim($_POST["cargo"]))){
        $cargoEmple = filter_var($_POST["cargo"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }
    if(isset($_POST["area"]) && !empty(trim($_POST["area"]))){
        $areaEmple = filter_var($_POST["area"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }
    if(isset($_POST["fecha"]) && !empty(trim($_POST["fecha"]))){
        $fechaIngresoEmple = filter_var($_POST["fecha"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }
    if(isset($_POST["salario"]) && !empty(trim($_POST["salario"]))){
        $salarioEmple = filter_var($_POST["salario"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }
    if(isset($_POST["estado"]) && !empty(trim($_POST["estado"]))){
        $estadoEmple = filter_var($_POST["estado"], FILTER_SANITIZE_FULL_SPECIAL_CHARS); 
    }
    if(isset($_POST["correo"]) && !empty(trim($_POST["correo"]))){
        $correoEmple = filter_var($_POST["correo"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }
    if(isset($_POST["telefono"]) && !empty(trim($_POST["telefono"]))){
        $telefonoEmple = filter_var($_POST["telefono"], FILTER_SANITIZE_FULL_SPECIAL_CHARS); 
    }
     $ruta = null;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png'];
    $tipo_archivo = $_FILES['foto']['type'];

    if (!in_array($tipo_archivo, $tipos_permitidos)) {
        echo json_encode(["status" => "error", "message" => "Solo se permiten archivos JPG, JPEG y PNG."]);
        $mysql->desconectar();
        exit();
    }

    $extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $nombre_foto = uniqid("emp_") . "." . $extension;
    $ruta_destino = '../Media/' . $nombre_foto;

    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino)) {
        echo json_encode(["status" => "error", "message" => "Error al cargar la imagen."]);
        $mysql->desconectar();
        exit();
    }

    $ruta ='Media/'.$nombre_foto;
  
}

$mysql->efectuarConsulta("UPDATE empleados
 SET nombre_emple= '$nombreEmple',
  numero_documento_emple= $numdocEmple,
   cargo_emple= '$cargoEmple', 
   area_emple= '$areaEmple',
   salario_base_emple= $salarioEmple, 
   estado_emple='$estadoEmple',
   correo_emple= '$correoEmple', 
   telefono_emple=$telefonoEmple,
   foto_emple='$ruta'
 WHERE id_emple = $id"); 
}
$mysql->desconectar();

header("location: ../dashboard.php");
exit();

?>
