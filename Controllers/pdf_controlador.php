<?php 
//* clase pdf para generar el reporte

require_once '../Modelos/MySQL.php';

class ControllerPdf{

    public function listarActivos($estado){

     $mysql = new MySQL();
     $mysql->conectar();
     $consulta ="SELECT FROM empleados 
    JOIN cargos ON id_cargo = cargo_emple 
    JOIN areas ON id_area = area_emple 
    WHERE estado_emple = '$estado'";
     $result = $mysql->efectuarConsulta($consulta);
     if(mysqli_num_rows($result) > 0){
       while($fila = $result->fetch_assoc()):
        $empleados[] = $fila;
       endwhile;
     }
     else{
        $empleados = 0;
     }
     return $empleados;
    }

    public function empleadosPorArea($area){
        $mysql = new MySQL();
        $mysql->conectar();
        $sql ="SELECT*FROM empleados 
    JOIN cargos ON id_cargo = cargo_emple 
    JOIN areas ON id_area = area_emple 
    WHERE areas.nombre_area = '$area'";
    $datos = $mysql->efectuarConsulta($sql);
        if(mysqli_num_rows($datos) > 0){
            while($fila = $datos->fetch_assoc()):
                $empleados[] = $fila;
            endwhile;
        }
        else{
            $empleados = 0;
        }
        return $empleados;
    }
}