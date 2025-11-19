<?php

session_start();
// recibir id de la vista para cambiar estado a inactivo

// llamo la clase mysql

require_once'../Modelos/MySQL.php';

$sql = new MySQL();

$sql->conectar();

if($_SERVER['REQUEST_METHOD']=== 'GET'){

    if(isset($_GET["id"]) && !empty(trim($_GET['id']))){
     $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    }
}

$sql->efectuarConsulta("UPDATE empleados SET estado_emple='Inactivo' WHERE id_emple = $id");

$sql->desconectar();
header("location: ../dashboard.php");
exit();

?>