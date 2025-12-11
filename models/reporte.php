<?php
require_once("../PDF/fpdf.php");
require_once("conexion.php");

$sql = "SELECT * FROM estudiante";
$result = $conexion->query($sql);

class PDF extends FPDF
{
    private $headerBg = [30, 60, 130];     
    private $headerText = [255, 255, 255]; 
    private $tableHeaderBg = [40, 90, 160];
    private $tableHeaderText = [255, 255, 255];
    private $rowBg1 = [245, 245, 245];     
    private $rowBg2 = [225, 235, 245];     

    function Header()
    {
        $this->SetFillColor($this->headerBg[0], $this->headerBg[1], $this->headerBg[2]);
        $this->SetTextColor($this->headerText[0], $this->headerText[1], $this->headerText[2]);
        $this->SetFont('Arial', 'B', 18);
        $this->Cell(0, 15, utf8_decode('Reporte de Estudiantes'), 0, 1, 'C', true);
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(0, 8, 'Fecha: ' . date('d/m/Y'), 0, 1, 'R');
        $this->SetDrawColor(30, 60, 130);
        $this->SetLineWidth(1);
        $this->Line(10, 33, 200, 33);
        $this->Ln(5);
        $this->SetFont('Arial', 'B', 11);
        $this->SetFillColor($this->tableHeaderBg[0], $this->tableHeaderBg[1], $this->tableHeaderBg[2]);
        $this->SetTextColor($this->tableHeaderText[0], $this->tableHeaderText[1], $this->tableHeaderText[2]);
        $this->Cell(30, 10, 'Cedula', 1, 0, 'C', true);
        $this->Cell(60, 10, 'Nombre', 1, 0, 'C', true);
        $this->Cell(60, 10, 'Apellido', 1, 0, 'C', true);
        $this->Cell(40, 10, 'Telefono', 1, 1, 'C', true);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 9);
        $this->SetTextColor(120, 120, 120);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$fpdf = new PDF();
$fpdf->AliasNbPages();
$fpdf->AddPage();
$fpdf->SetFont('Arial', '', 10);
$fill = false;
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        if ($fill) {
            $fpdf->SetFillColor(245, 245, 245); 
        } else {
            $fpdf->SetFillColor(225, 235, 245); 
        }
        $fpdf->Cell(30, 10, utf8_decode($row['est_cedula']), 1, 0, 'C', true);
        $fpdf->Cell(60, 10, utf8_decode($row['est_nombre']), 1, 0, 'L', true);
        $fpdf->Cell(60, 10, utf8_decode($row['est_apellido']), 1, 0, 'L', true);
        $fpdf->Cell(40, 10, utf8_decode($row['est_telefono']), 1, 1, 'C', true);

        $fill = !$fill; 
    }
} else {
    $fpdf->SetFillColor(255, 220, 220);
    $fpdf->Cell(0, 10, 'No existen registros', 1, 1, 'C', true);
}

$fpdf->Output();
