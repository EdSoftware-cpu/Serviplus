<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: Vistas/login.php");
    exit();
}

// Instancio la clase
require_once 'Modelos/MySQL.php';

$mysql = new MySQL();
$mysql->conectar();

$consulta = $mysql->efectuarConsulta("
    SELECT 
        id_emple, 
        nombre_emple, 
        numero_documento_emple, 
        nombre_cargo, 
        nombre_area, 
        fecha_ingreso_emple, 
        salario_base_emple, 
        estado_emple, 
        correo_emple, 
        telefono_emple, 
        foto_emple 
    FROM empleados 
    JOIN cargos ON id_cargo = cargo_emple 
    JOIN areas ON id_area = area_emple
");
$consulta2 = $mysql->efectuarConsulta("SELECT id_area, nombre_area FROM areas ORDER BY nombre_area");

$admin = ($_SESSION['cargo'] == 2);

$mysql->desconectar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
   <link rel="stylesheet" href="./assets/css/bootstrap.min.css" />
</head>
<body class="p-3">

    <div class="mb-3">
        <button id="btnSalir" class="btn btn-danger btn-sm">Cerrar Sesión</button>
        <?php if($_SESSION['cargo']==2): ?>

        <a href="./Controllers/Agregar.php" class="btn btn-success btn-sm">Agregar</a>
        <a href="./Controllers/GenerarPdfEmpleados.php?tipo=Activo" class="btn btn-success btn-sm" target="_blank">Generar Reporte</a>
        <form action="./Controllers/GenerarPdfEmpleados.php" method="get" target="_blank"> 
            <input type="hidden" name="tipo" value="area">
            <div class="mb-3">
          <select  name="id_area" class="form-select w-50" required placeholder="Selecione El Departamento">
            <!-- <option selected>Selecione El Departamento</option> -->
            <?php while($area = mysqli_fetch_assoc($consulta2)){
                 echo '<option value="'.$area['id_area'].'" >'.htmlspecialchars($area['nombre_area']).'</option>';
            } 
            ?>
          </select>
        </div>
        <button type="submit" class="btn btn-success btn-sm">Reporte por Departamento</button>
        </form>
        <div class="col-">
            <div class="card-shadow-sm border-0">
                <div class="card-body">
                    <div class="col-md-6 text-center">
                        <h5>Empleados por Areas</h5>
                        <canvas id="graficosDepartamento"></canvas>
                    </div>
                    <div class="col-md-6 text-center">
                        <h5>Empleados por cargo</h5>
                        <canvas id="graficoCargo"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="assets/js/graficos.js"></script>
        <?php endif ?>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-success text-center">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Número Documento</th>
                    <th>Cargo</th>
                    <th>Área</th>
                    <th>Fecha</th>
                    <th>Salario</th>
                    <th>Estado</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Foto</th>
                    <?php if ($_SESSION['cargo'] == 2): ?>
                        <th>Acciones</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = $consulta->fetch_assoc()): ?>
                    <tr>
                        <td class="text-center"><?= $fila['id_emple'] ?></td>
                        <td><?= htmlspecialchars($fila['nombre_emple']) ?></td>
                        <td class="text-center"><?= $fila['numero_documento_emple'] ?></td>
                        <td class="text-center"><?= htmlspecialchars($fila['nombre_cargo']) ?></td>
                        <td class="text-center"><?= htmlspecialchars($fila['nombre_area']) ?></td>
                        <td class="text-center"><?= htmlspecialchars($fila['fecha_ingreso_emple']) ?></td>
                        <td class="text-center"><?= filter_var($fila['salario_base_emple'], FILTER_SANITIZE_NUMBER_INT) ?></td>
                        <td class="text-center"><?= htmlspecialchars($fila['estado_emple']) ?></td>
                        <td class="text-center"><?= htmlspecialchars($fila['correo_emple']) ?></td>
                        <td class="text-center"><?= htmlspecialchars($fila['telefono_emple']) ?></td>
                        <td class="text-center">
                            <?php if ($fila['foto_emple']): ?>
                                <img src="<?= $fila['foto_emple'] ?>" alt="foto" width="60" class="rounded">
                            <?php else: ?>
                                Sin foto
                            <?php endif; ?>
                        </td>

                        <?php if ($_SESSION['cargo'] == 2): ?>
                            <td class="text-center">
                                <!-- Botón Editar -->
                                <a href="editarForm.php?
                                    &id=<?= $fila['id_emple'] ?>
                                    "
                                   class="btn btn-success btn-sm">
                                    Editar
                                </a>

                                <!-- Botón Eliminar (cambiar estado a INACTIVO) -->
                                <a href="./Controllers/CambiarEstado.php?id=<?= $fila['id_emple'] ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('¿Seguro que deseas eliminar esta persona?')">
                                    Eliminar
                                </a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   <script src="assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>
 <script>
    $(document).ready(function (){
        $("#btnSalir").on("click", function(e){
            e.preventDefault();

            Swal.fire({
                title: '¿Cerrar Sesion?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Cerrar Sesion',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then((result)=>{
                if(result.isConfirmed){
                    $.ajax({
                        url: "Controllers/logout.php",
                        type: "POST",
                        success: function() {
                            Swal.fire({
                                icon: 'success',
                                title: 'Sesion Cerrada',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(()=>{
                                window.location.href = "./Vistas/login.php";
                            });
                        },
                        error: function(){
                            Swal.fire('Error', 'No se pudo cerrar la sesion', 'error')
                        }
                    });
                }
            });
        });
    });
</script> 