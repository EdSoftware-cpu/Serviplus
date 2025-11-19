<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Busqueda</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body class="bg bg-ligth ">
    <div class="row d-flex justify-content-center">
  <div class="col-6">
<form action="Buscar.php" method="get" class="form-control py-5 mx-20 mt-5" >
      <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label"
          >Numero Documento Empleado</label
        >
        <input
          type="text"
          class="form-control"
          id="numdoc"
          name="numdoc"
          placeholder="Numero De Identidad"
          required
        />
      </div>
      <div class="mb-3">
        <button type="submit" class="btn btn-success">Buscar</button>
        <a href="../../index.php"
          ><button type="button" class="btn btn-danger">Regresar</button></a
        >
      </div>
    </form>
    </div>
    </div>
  
    

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
<?php
// REQUERIMIENTOS DEL CASO :: CRUD EMPLEADOS PARTE 1

// ENTRADAS :: 

// Numero de documento, cargo, area

// PROCESOS ::

// select de empleados
// Condicion(where) numero_documento_empleado = @numdoc ;

//  SALIDAS ::

// una tabla con los datos del emplado segun los datos de entrada





// llamo e instancio la clase sql

require_once '../Modelos/MySQL.php';

$sql = new MySQL();

// nos conectamos a la base de datos

$sql ->conectar();

// PROCESAMOS  Y 'SANITIZAMOS LOS DATOS
if($_SERVER['REQUEST_METHOD'] === 'GET'){
if(isset($_GET["numdoc"]) && !empty(trim($_GET["numdoc"]))){
$numdocEmple = filter_var($_GET["numdoc"], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
}
}
// ejecutamos la cosulta sql
$cons = $sql->efectuarConsulta("SELECT id_emple, nombre_emple, numero_documento_emple, cargo_emple, area_emple, fecha_ingreso_emple, salario_base_emple, estado_emple, correo_emple, telefono_emple FROM empleados WHERE numero_documento_emple LIKE '%$numdocEmple%';");
if($cons->num_rows > 0){
  echo'<div class="row">';
  echo'<div class="col-8">';
    echo"<table class='table table-bordered table-hover'>";
    echo"<thead class='table-dark'>";
    echo " 
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Numero Dcumento</th>
                <th>Cargo</th>
                <th>Area</th>
                <th>Fecha</th>
                <th>Salario</th>
                <th>Estado</th>
                <th>Correo</th>
                <th>Telefono</th>
            </tr>";
   echo"</thead>";
while($fila = $cons->fetch_assoc()){
   echo"<tbody>"; 
    echo "<tr>";
    echo "<td>".$fila['id_emple']."</td>";
    echo "<td>".$fila['nombre_emple']."</td>";
    echo "<td>".$fila['numero_documento_emple']."</td>";
    echo "<td>".$fila['cargo_emple']."</td>";
    echo "<td>".$fila['area_emple']."</td>";
    echo "<td>".$fila['fecha_ingreso_emple']."</td>";
    echo "<td>".$fila['salario_base_emple']."</td>";
    echo "<td>".$fila['estado_emple']."</td>";
    echo "<td>".$fila['correo_emple']."</td>";
    echo "<td>".$fila['telefono_emple']."</td>";
    echo"</tr>";
    echo"</tbody>";
    
}
echo"</table>";
echo'</div>';
echo'</div>';


}
else{
    echo"No hay Coincidencias con '$numdocEmple'";
}



$sql ->desconectar();

exit();

?>
