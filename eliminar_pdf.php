<?php
$archivo = $_GET['archivo'] ?? '';
$ruta = "pdfs/$archivo";

if (!$archivo || !file_exists($ruta)) {
    die("❌ Archivo no válido. <a href='listar_pdf.php'>Volver</a>");
}

if ($_POST['confirmar'] ?? '' === 'si') {
    unlink($ruta);
    echo "✅ PDF eliminado. <a href='listar_pdf.php'>Volver al listado</a>";
    exit;
}
?>

<h2>⚠ Eliminar PDF</h2>
<p>¿Seguro que deseas eliminar <b><?= htmlspecialchars($archivo) ?></b>?</p>

<form method="POST">
    <button type="submit" name="confirmar" value="si">✅ Sí, eliminar</button>
    <a href="listar_pdf.php">❌ No, cancelar</a>
</form>
