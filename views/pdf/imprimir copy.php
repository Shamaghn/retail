<?php
require('views/pdf/fpdf.php');
require('config/db.php'); // Asegúrate de que aquí configuras correctamente PDO





if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $factura = $_POST["factura"];
}





// Obtener datos desde MySQL usando PDO
$factura_id = $factura; // Puedes cambiarlo dinámicamente

$query = "SELECT (a.TotalMonto - a.SaldoConDespuesto) as MonDes,  a.* FROM envios as a WHERE a.NueroGuia = :factura_id";
$stmt = $pdo->prepare($query);
$stmt->bindParam(':factura_id', $factura_id, PDO::PARAM_STR);
$stmt->execute();
$datos = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$datos) {
    die("No se encontraron datos para la factura.");
}

class PDF extends FPDF
{
    function Header()
    {
        $this->Image('asset/img/LogoNuevo.png', 10, 5, 40);
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(190, 10, ('MULTIBOX'), 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Cell(190, 5, utf8_decode ('Tu empresa confiable de envíos'), 0, 1, 'C');
        $this->Cell(190, 5, ('Tegucigalpa - Honduras | Tel: (504)3195-9456 | Email: ventas@multiboxhn.com'), 0, 1, 'C');
        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(100, 100, 100);
        $this->Cell(190, 10, utf8_decode ('Gracias por su compra | Factura generada automáticamente'), 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);

// Sección de datos de la factura
$pdf->SetFillColor(230, 230, 230);
$pdf->Cell(190, 10, "Factura No. " . ($datos['NueroGuia']) . " | Fecha: " . date("d/m/Y"), 0, 1, 'C', true);
$pdf->Ln(5);

// Datos de envío y destino en dos columnas
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(95, 10, utf8_decode ("Datos de Envío:"), 0, 0, 'L');
$pdf->Cell(95, 10, "Datos de Destino:", 0, 1, 'L');

$pdf->SetFont('Arial', '', 10);
$pdf->Cell(95, 5, ("Identidad: " . $datos['IdentidadEnvia']), 0, 0, 'L');
$pdf->SetX(105); // Mueve la posición al lado derecho
$pdf->Cell(95, 5, ("Identidad: " . $datos['IndeitdadRecibe']), 0, 1, 'L');

$pdf->Cell(95, 5, ("Nombre: " . $datos['NombreEnvia']), 0, 0, 'L');
$pdf->SetX(105);
$pdf->Cell(95, 5, ("Nombre: " . $datos['NombreRecibe']), 0, 1, 'L');

$pdf->Cell(95, 5, "Celular: " . $datos['CelularEnvia'], 0, 0, 'L');
$pdf->SetX(105);
$pdf->Cell(95, 5, "Celular: " . $datos['CelularRecibe'], 0, 1, 'L');

$pdf->SetX(105);
$pdf->Cell(95, 5, utf8_decode ("Dirección: " . $datos['DireccionDestino']), 0, 1, 'L');
$pdf->Ln(5);

// Tabla de productos

$pdf->SetFillColor(50, 50, 50);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(30, 10, utf8_decode ("Guía"), 1, 0, 'C', true);
$pdf->Cell(70, 10, ("Producto"), 1, 0, 'C', true);
$pdf->Cell(30, 10, ("% Descuento"), 1, 0, 'C', true);
$pdf->Cell(30, 10, ("Descuento ($)"), 1, 0, 'C', true);
$pdf->Cell(30, 10, ("Total"), 1, 1, 'C', true);

// Datos del producto
$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(30, 10, ($datos['NueroGuia']), 1, 0, 'C');
$pdf->Cell(70, 10, ($datos['DescripcionProducto']), 1, 0, 'C');
$pdf->Cell(30, 10, $datos['PorcenPromocion'], 1, 0, 'C');
$pdf->Cell(30, 10, "L. " . $datos['SaldoConDespuesto'], 1, 0, 'C');
$pdf->Cell(30, 10, "L. " . number_format($datos['TotalMonto'], 2), 1, 1, 'C');

// Total de la factura
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(200, 200, 200);
$pdf->Cell(150, 10, "Total a Pagar:", 1, 0, 'R', true);
$pdf->Cell(40, 10, "L. " . number_format($datos['MonDes'], 2), 1, 1, 'C', true);

$pdf->Ln(10);
$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(190, 10, ("Gracias por su compra"), 0, 1, 'C');

// Generar el archivo PDF
$pdf->Output();