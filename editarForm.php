<?php 

session_start();

if (!isset($_SESSION['usuario_id'])) {
header("Location: Vistas/login.php");
exit();
}
require_once'./Modelos/MySQL.php';

$sql = new MySQL();

$sql->conectar();

$id = $_GET['id'];

$resultado = $sql->efectuarConsulta("SELECT*FROM empleados WHERE id_emple = $id");

$consult = $sql->efectuarConsulta("SELECT*FROM areas");

$consult2 = $sql->efectuarConsulta("SELECT*FROM cargos");

$empleado = mysqli_fetch_assoc($resultado);

$sql->desconectar();



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
</head>
<body>
    <form action="Controllers/Editar.php" method="post" enctype="multipart/form-data">
       <input type="hidden" name="id" value="<?= $empleado["id_emple"]; ?>">
        <div class="mb-3">
          <label for="exampleFormControlInput1" class="form-label"
            >Nombre Empleado</label
          >
          <input
            type="text"
            class="form-control"
            id="nombre"
            name="nombre"
            value="<?= htmlspecialchars($empleado['nombre_emple']); ?>"
            required
          />
        </div>
        <div class="mb-3">
          <label for="exampleFormControlInput1" class="form-label"
            >Documento de Identidad</label
          >
          <input
            type="text"
            class="form-control"
            id="numdoc"
            name="numdoc"
             value="<?php htmlspecialchars($empleado['numero_documento_emple']); ?>"
            required
          />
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
          <label for="exampleFormControlInput1" class="form-label"
            >Fecha
          </label>
          <input
            type="date"
            class="form-control"
            id="fecha"
            name="fecha"
             value="<?php htmlspecialchars($empleado['fecha_ingreso_emple']); ?>"
            required
          />
        </div>
        <div class="mb-3">
          <label for="exampleFormControlInput1" class="form-label"
            >Salario Empleado</label
          >
          <input
            type="number"
            class="form-control"
            id="salario"
            name="salario"
             value="<?php htmlspecialchars($empleado['salario_base_emple']); ?>"
            required
          />
        </div>
        <div class="mb-3">
          <label for="exampleFormControlInput1" class="form-label"
            >Estado</label
          >
          <input
            type="text"
            class="form-control"
            id="estado"
            name="estado"
             value="<?php htmlspecialchars($empleado['estado_emple']); ?>"
            required
          />
        </div>
        <div class="mb-3">
          <label for="exampleFormControlInput1" class="form-label"
            >Correo</label
          >
          <input
            type="text"
            class="form-control"
            id="correo"
            name="correo"
             value="<?php htmlspecialchars($empleado['correo_emple']); ?>"
            required
          />
        </div>
        <div class="mb-3">
          <label for="exampleFormControlInput1" class="form-label"
            >Telefono</label
          >
          <input
            type="text"
            class="form-control"
            id="telefono"
            name="telefono"
             value="<?php htmlspecialchars($empleado['telefono_emple']); ?>"
            required
          />
        </div>
         <div class="mb-3">
          <label for="exampleFormControlInput1" class="form-label"
            >Foto Empleado</label
          >
          <input
            type="file"
            class="form-control"
            id="foto"
            name="foto"
            value="<?=$empleado['foto_emple']; ?>"
            required
          />
        </div>
        <div class="mb-3">
          <button type="submit" class="btn btn-success">Guardar</button>
          <a href="./index.php"
            ><button type="button" class="btn btn-danger">Regresar</button></a
          >
        </div>
      </form>
       <script src="../assets/js/bootstrap.bundle.min.js"></script>
       <!-- text de ejemplo para hacer cambios en un comit  -->
</body>
</html>
