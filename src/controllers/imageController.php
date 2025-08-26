<?php
require_once '../model/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['form_type'] === 'eliminar_imagen') {
    $imagen_id = $_POST['imagen_id'];
    $habitacion_id = $_POST['habitacion_id'];

    // Obtener ruta de la imagen
    $stmt = $pdo->prepare("SELECT url_imagen FROM imagenes_habitaciones WHERE id = ?");
    $stmt->execute([$imagen_id]);
    $img = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($img) {
        $rutaFisica = __DIR__ . '/../../public/' . $img['url_imagen'];
        if (file_exists($rutaFisica)) {
            unlink($rutaFisica); // Elimina archivo físico
        }

        // Eliminar de la BD
        $stmtDel = $pdo->prepare("DELETE FROM imagenes_habitaciones WHERE id = ?");
        $stmtDel->execute([$imagen_id]);
    }

    // Redirigir de nuevo a la vista de imágenes
    header("Location: ../views/containers/imagenes_habitacion.php?id=" . $habitacion_id);
    exit;
}
?>
