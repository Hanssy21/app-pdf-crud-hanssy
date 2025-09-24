<?php
require_once 'vendor/autoload.php';

$archivo = $_GET['archivo'] ?? '';
$ruta = "pdfs/$archivo";

if (!$archivo || !file_exists($ruta)) {
    die("❌ Archivo no encontrado. <a href='listar_pdf.php'>Volver</a>");
}

if ($_POST) {
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];

    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 15, $titulo, 0, 1, 'C');
    $pdf->SetFont('helvetica', '', 12);
    $pdf->Write(0, $contenido);
    $pdf->Write(0, "\n\nActualizado el: " . date('d/m/Y H:i:s'));

    $pdf->Output($ruta, 'F');

    echo "✅ PDF actualizado: <a href='$ruta' target='_blank'>Ver</a> | 
          <a href='listar_pdf.php'>Volver al listado</a>";
    exit;
}
?>

<h2>✏ Editar PDF</h2>
<form method="POST">
    <label>Nuevo Título:</label><br>
    <input type="text" name="titulo" required><br><br>

    <label>Nuevo Contenido:</label><br>
    <textarea name="contenido" required></textarea><br><br>

    <button type="submit">Actualizar PDF</button>
</form>
<a href="listar_pdf.php">↩ Cancelar</a>
