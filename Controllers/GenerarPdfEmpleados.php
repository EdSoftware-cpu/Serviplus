<?php
session_start();


require_once'../libs/fpdf/fpdf.php';
// require_once'pdf_controlador.php';
require_once '../Modelos/MySQL.php';

$mysql= new MySQL();
$mysql->conectar();


class PDF extends FPDF{




    function header()
    {
        
        $this->SetTextColor(0, 0, 0);
        $this->SetFont('Arial','B', 14);
        $this->Cell(0, 10, 'Listado De Empleados', 0, 1, 'C');
         $this->SetFillColor(34, 139, 34);
         $this->SetFont('Arial','I', 8);
         $this->Cell(0, 8, 'Fecha '.date('Y-m-d'), 0, 1, 'C' );
        $this->Ln(5);
       


        $this->Cell(48, 10, 'Nombre Completo', 1, 0, 'C');
        $this->Cell(28, 10, 'Documento', 1, 0, 'C');
        $this->Cell(24, 10, 'Cargo', 1, 0, 'C');
        $this->Cell(30, 10, 'Area', 1, 0, 'C');
        $this->Cell(24, 10, 'Salario', 1, 0, 'C');
        $this->Cell(20, 10, 'Fecha', 1, 0, 'C');
        $this->Cell(16, 10, 'Estado', 1, 0, 'C');
       
        
    }
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Pagina'.$this->PageNo(), 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->Ln();
$contador = 0;
$pdf->SetFont('Arial', 'B', 11);

$tipo = $_GET['tipo'];

if($tipo == 'Activo'){
$consulta ="SELECT nombre_emple,
 numero_documento_emple,
  nombre_cargo, nombre_area,
   salario_base_emple, fecha_ingreso_emple, estado_emple FROM empleados 
   JOIN cargos ON id_cargo = cargo_emple JOIN areas ON id_area = area_emple 
   WHERE estado_emple = 'Activo'";
  $resultado = $mysql->efectuarConsulta($consulta);

  while($fila = mysqli_fetch_assoc($resultado)){
        $pdf->Cell(48, 10, $fila['nombre_emple'], 1);
    $pdf->Cell(28, 10, $fila['numero_documento_emple'], 1);
    $pdf->Cell(24, 10, $fila['nombre_cargo'], 1);
    $pdf->Cell(30, 10, $fila['nombre_area'], 1);
    $pdf->Cell(24, 10, $fila['salario_base_emple'], 1);
    $pdf->Cell(20, 10, $fila['fecha_ingreso_emple'], 1);
    $pdf->Cell(16, 10, $fila['estado_emple'], 1, 1);
  }
}
elseif($tipo == 'area' && isset($_GET['id_area'])){
$area = $_GET['id_area'];
$consult2 = $mysql->efectuarConsulta("SELECT nombre_area FROM areas WHERE id_area = $area");
$consulta3 ="SELECT nombre_emple,
 numero_documento_emple,
  nombre_cargo, nombre_area,
   salario_base_emple, fecha_ingreso_emple, estado_emple FROM empleados 
   JOIN cargos ON id_cargo = cargo_emple JOIN areas ON id_area = area_emple 
   WHERE empleados.area_emple = $area";
   $resultado2 = $mysql->efectuarConsulta($consulta3);
  while($fila = mysqli_fetch_assoc($resultado2)){
    $pdf->Cell(48, 10, $fila['nombre_emple'], 1);
    $pdf->Cell(28, 10, $fila['numero_documento_emple'], 1);
    $pdf->Cell(24, 10, $fila['nombre_cargo'], 1);
    $pdf->Cell(30, 10, $fila['nombre_area'], 1);
    $pdf->Cell(24, 10, $fila['salario_base_emple'], 1);
    $pdf->Cell(20, 10, $fila['fecha_ingreso_emple'], 1);
    $pdf->Cell(16, 10, $fila['estado_emple'], 1, 1);
  }
}
$mysql->desconectar();



ob_end_clean();
$pdf->Output('I', 'Listado_Empleado.pdf');
?>
