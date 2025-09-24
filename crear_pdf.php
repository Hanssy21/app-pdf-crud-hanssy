<?php
require_once 'vendor/autoload.php';

if ($_POST) {
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];

    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 15, $titulo, 0, 1, 'C');
    $pdf->SetFont('helvetica', '', 12);
    $pdf->Write(0, $contenido);
    $pdf->Write(0, "\n\nCreado el: " . date('d/m/Y H:i:s'));

    if (!is_dir(__DIR__ . '/pdfs')) {
    mkdir(__DIR__ . '/pdfs', 0777, true);
}

$nombre = 'doc_' . time() . '.pdf';
$pdf->Output(__DIR__ . '/pdfs/' . $nombre, 'F');


    echo "✅ PDF creado: <a href='pdfs/$nombre' target='_blank'>Ver</a> | 
          <a href='listar_pdf.php'>Ver todos</a>";
    exit;
}
?>

<h2>Crear Nuevo PDF</h2>
<form method="POST">
    <label>Título:</label><br>
    <input type="text" name="titulo" required><br><br>

    <label>Contenido:</label><br>
    <textarea name="contenido" required></textarea><br><br>

    <button type="submit">Crear PDF</button>
</form>
<a href="listar_pdf.php">📄 Ver todos los PDFs</a>
