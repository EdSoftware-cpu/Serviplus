<?php
// llamar un json
header('Content-Type: applicaation/json');
require_once'../Modelos/MySQL.php';
$mysql= new MySQL();
$mysql->conectar();

$tipo = $_GET['tipo'];

// realizar consulta segun el tipo

if($tipo == 'areas'){
$Consulta ="
SELECT areas.nombre_area AS label, COUNT(id_emple) AS cuenta FROM empleados 
LEFT JOIN areas ON id_area = area_emple 
WHERE estado_emple = 'Activo' 
GROUP BY areas.id_area 
ORDER BY areas.nombre_area";

}elseif($tipo == 'cargos'){
$Consulta ="
SELECT cargos.nombre_cargo AS label, COUNT(id_emple) AS cuenta FROM empleados 
LEFT JOIN cargos ON id_cargo = cargo_emple 
WHERE estado_emple = 'Activo' 
GROUP BY cargos.id_cargo
ORDER BY cargos.nombre_cargo";

}else{
    echo("Error");
}
$resultado = $mysql->efectuarConsulta($Consulta);
// guardo los ombre y la catidad
$datos =['labels'=> [], 'counts' =>[]];
while($fila = mysqli_fetch_assoc($resultado)){
// guarada los nombre de los departamento o cargos 
    $datos['labels'][]= $fila['label'];
// guarda la cantidad de empleados activos
    $datos['counts'][]= $fila['cuenta'];
}
echo json_encode($datos);
$mysql->desconectar();

?>