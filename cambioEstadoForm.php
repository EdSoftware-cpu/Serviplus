<?php

session_start();

if (!isset($_SESSION['usuario_id'])) {
header("Location: ../Vistas/login.php");
exit();
}
// envio el id del empleado para cambiarle el estado

$id = $_GET["id"];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Vista Eliminar</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
</head>
<body>
<form action="Controllers/CambiarEstado.php" method="get">
<input type="hidden" name="id" value="<?php echo $id; ?>">
</form>


  <script src="../assets/js/bootstrap.bundle.min.js"></script>   
</body>
</html>