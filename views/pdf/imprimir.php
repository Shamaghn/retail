<?php
require('views/pdf/fpdf.php');
require('config/db.php');

// 👉 CARGAR PHP QR CODE (LOCAL)
require_once __DIR__ . '../../../qr/qrlib.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $factura = $_POST["factura"];
}

// ================== CONSULTA ==================
$query = "
SELECT 
    a.*,
    (a.TotalMonto - a.SaldoConDespuesto) AS TotalPagar
FROM envios a
WHERE a.NueroGuia = :factura
";

$stmt = $pdo->prepare($query);
$stmt->bindParam(':factura', $factura, PDO::PARAM_STR);
$stmt->execute();
$datos = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$datos) {
    die("No se encontraron datos para la factura.");
}

// ================== GENERAR QR ==================
$qrText = "Factura: {$datos['NueroGuia']}
Cliente: {$datos['NombreRecibe']}
Total: L. " . number_format($datos['TotalPagar'], 2);

$qrFile = sys_get_temp_dir() . "/qr_{$datos['NueroGuia']}.png";
QRcode::png($qrText, $qrFile, QR_ECLEVEL_L, 4);

// ================== PDF ==================
class PDF extends FPDF
{
    function Header()
    {
        $this->Image('asset/img/LogoNuevo.png', 10, 5, 40);
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(190, 10, 'MULTIBOX', 0, 1, 'C');

        $this->SetFont('Arial', '', 10);
        $this->Cell(190, 5, utf8_decode('Tu empresa confiable de envíos'), 0, 1, 'C');
        $this->Cell(190, 5, 'Tegucigalpa - Honduras | Tel: (504)3195-9456', 0, 1, 'C');
        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(190, 10, utf8_decode('Gracias por su compra'), 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

// ================== DATOS ==================
$pdf->SetFillColor(230,230,230);
$pdf->Cell(190, 8, "Factura No. {$datos['NueroGuia']} | Fecha: ".date('d/m/Y'), 0, 1, 'C', true);
$pdf->Ln(3);

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(95, 7, utf8_decode('Datos de Envío'), 0, 0);
$pdf->Cell(95, 7, 'Datos de Destino', 0, 1);

$pdf->SetFont('Arial', '', 9);
$pdf->Cell(95, 6, "Nombre: {$datos['NombreEnvia']}", 0, 0);
$pdf->Cell(95, 6, "Nombre: {$datos['NombreRecibe']}", 0, 1);

$pdf->Cell(95, 6, "Celular: {$datos['CelularEnvia']}", 0, 0);
$pdf->Cell(95, 6, "Celular: {$datos['CelularRecibe']}", 0, 1);

$pdf->Cell(190, 6, utf8_decode("Dirección destino: {$datos['DireccionDestino']}"), 0, 1);
$pdf->Ln(4);

// ================== TABLA ==================
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetFillColor(50,50,50);
$pdf->SetTextColor(255,255,255);

$pdf->Cell(40, 7, utf8_decode ('Guía'), 1, 0, 'C', true);
$pdf->Cell(80, 7, 'Producto', 1, 0, 'C', true);
$pdf->Cell(35, 7, 'Descuento', 1, 0, 'C', true);
$pdf->Cell(35, 7, 'Total', 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(0,0,0);

$pdf->Cell(40, 7, $datos['NueroGuia'], 1);
$pdf->Cell(80, 7, utf8_decode($datos['DescripcionProducto']), 1);
$pdf->Cell(35, 7, 'L. ' . number_format($datos['SaldoConDespuesto'],2), 1, 0, 'R');
$pdf->Cell(35, 7, 'L. ' . number_format($datos['TotalMonto'],2), 1, 1, 'R');

// ================== TOTAL ==================
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(155, 8, 'TOTAL A PAGAR', 1, 0, 'R');
$pdf->Cell(35, 8, 'L. ' . number_format($datos['TotalPagar'],2), 1, 1, 'R');

// ================== QR ==================
$pdf->Image($qrFile, 160, 235, 30);

$pdf->Output();
