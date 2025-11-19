<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
header("Location: ../Vistas/login.php");
exit();
}
// traigo los datos de las tablas cargos y departamentos

require_once '../Modelos/MySQL.php';

$sqlClase = new MySQL();

$sqlClase->conectar();

$consult= $sqlClase->efectuarConsulta("SELECT*FROM areas");
$consult2= $sqlClase->efectuarConsulta("SELECT*FROM cargos");

$sqlClase ->desconectar();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Empleados</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
</head>
<body>
    <div class="container-fluid">
     <div class="col-6">
     <form action="Agregar.php" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="Nombre" class="form-label">Nombre Empleado</label>
        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Escriba el Nombre" required>
      </div>
      <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Número De Documento</label>
        <input type="number" class="form-control" id="NumeroDocumento" name="NumeroDocumento" placeholder="Ingrese Numero de Documeto" required>
      </div>
    <div class="mb-3">
          <select class="form-select" aria-label="Default select example" id="area" name="area"  required>
            <option selected>Selecione El Departamento</option>
            <?php while($area = $consult->fetch_assoc()): ?>
            <option value="<?php echo $area["id_area"] ?>"><?php echo htmlspecialchars($area["nombre_area"] ); ?></option>
         <?php endwhile; ?>
          </select>
        </div>
       
        <div class="mb-3">
          <select class="form-select" aria-label="Default select example" id="cargo" name="cargo"  required>
               <option selected>Selecione El Cargo</option>
            <?php while($cargo = $consult2->fetch_assoc()): ?>
              <option value="<?php echo $cargo['id_cargo']; ?>"><?php echo htmlspecialchars($cargo['nombre_cargo']); ?></option>
              <?php endwhile; ?>
          </select>
        </div>
      
      <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Fecha De Ingreso</label>
        <input type="date" class="form-control" id="fechaIngreso" name="fechaIngreso">
      </div>
      <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Salario Base</label>
        <input type="number" class="form-control" id="salario" name="salario" placeholder="Ingese El Valor Del Salario">
      </div>
      <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Estado</label>
        <input type="text" class="form-control" id="estado"  name="estado" placeholder="Activo/Inactivo">
      </div>
      <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Correo Electronico</label>
        <input type="email" class="form-control" id="correo" name="correo" placeholder="name@example.com">
      </div>
      <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Numero De Telefono</label>
        <input type="number" class="form-control" id="telefono" name="telefono" placeholder="Ingrese El Numero De Telefono">
      </div>
      <div class="mb-3">
        <label for="foto" class="form-label">Foto Del Empleado</label>
        <input type="file" class="form-control" id="foto" name="foto" required  accept=".jpg,.jpeg,.png">
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input
          type="password"
          class="form-control"
          id="password"
          name="password"
          required
        />
      </div>
      <div class="mb-3">
        <button type="submit" class="btn btn-success">Agregar</button>
        <a href="../dashboard.php"><button type="button" class="btn btn-danger">Volver</button></a>
      </div>
   </form> 
     </div>
    </div>
  
     <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
// funcion agregar empleado

require_once '../Modelos/MySQL.php';

$mysql = new MySQL();

$mysql->conectar();


if($_SERVER["REQUEST_METHOD"]=== "POST"){
    if(isset($_POST["nombre"]) && !empty(trim($_POST["nombre"]))){
        $nombreEmple = filter_var($_POST["nombre"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }
  
    if(isset($_POST["NumeroDocumento"]) && !empty(trim($_POST["NumeroDocumento"]))){
       $numdocEmple = filter_var($_POST["NumeroDocumento"], FILTER_SANITIZE_NUMBER_INT); 

    }
    if(isset($_POST["cargo"]) && !empty(trim($_POST["cargo"]))){
        $cargoEmple = filter_var($_POST["cargo"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }
    if(isset($_POST["area"]) && !empty(trim($_POST["area"]))){
        $areaEmple = filter_var($_POST["area"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    }
    if(isset($_POST["fechaIngreso"]) && !empty(trim($_POST["fechaIngreso"]))){
        $fechaIngresoEmple = filter_var($_POST["fechaIngreso"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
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
    $password = $_POST['password'];
    $hash = password_hash($password, PASSWORD_BCRYPT);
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
    // Construcción de consulta
    $consulta = "
        INSERT INTO empleados 
        (id_emple, nombre_emple, numero_documento_emple, cargo_emple, area_emple, fecha_ingreso_emple, salario_base_emple, estado_emple, correo_emple, telefono_emple, foto_emple, pass_emple)
        VALUES (
            null,
            '$nombreEmple',
            '$numdocEmple',
            '$cargoEmple',
            '$areaEmple',
            '$fechaIngresoEmple',
            '$salarioEmple',
            '$estadoEmple',
            '$correoEmple',
            '$telefonoEmple',
            '$ruta',
            '$hash'
        )
    ";

    // echo $consulta; //  para depuración

    $resultado = $mysql->efectuarConsulta($consulta);

   
}

$mysql->desconectar();
// header("location: ../dashboard.php");
exit();
?>