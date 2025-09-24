<?php
$carpeta = "pdfs";
if (!is_dir($carpeta)) {
    mkdir($carpeta, 0777, true);
}
$archivos = glob("$carpeta/*.pdf");
?>

<h2>📂 Lista de PDFs Guardados</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Nombre</th>
        <th>Tamaño (KB)</th>
        <th>Fecha</th>
        <th>Acciones</th>
    </tr>

    <?php if (count($archivos) === 0): ?>
        <tr><td colspan="4">No hay PDFs guardados. <a href="crear_pdf.php">Crear uno</a></td></tr>
    <?php else: ?>
        <?php foreach ($archivos as $ruta): 
            $nombre = basename($ruta);
            $tamano = round(filesize($ruta) / 1024, 2);
            $fecha = date("d/m/Y H:i:s", filemtime($ruta));
        ?>
        <tr>
            <td><?= $nombre ?></td>
            <td><?= $tamano ?></td>
            <td><?= $fecha ?></td>
            <td>
                <a href="<?= $ruta ?>" target="_blank">👁 Ver</a> |
                <a href="editar_pdf.php?archivo=<?= urlencode($nombre) ?>">✏ Editar</a> |
                <a href="eliminar_pdf.php?archivo=<?= urlencode($nombre) ?>">🗑 Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

<br>
<a href="crear_pdf.php">➕ Crear Nuevo PDF</a>
