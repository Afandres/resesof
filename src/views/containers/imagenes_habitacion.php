<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../../model/config.php';

$habitacion_id = $_GET['id'] ?? null;
if (!$habitacion_id) {
    echo "ID de habitación no proporcionado.";
    exit;
}

// Obtener las imágenes de la habitación
$stmt = $pdo->prepare("SELECT * FROM imagenes_habitaciones WHERE habitacion_id = ?");
$stmt->execute([$habitacion_id]);
$imagenes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Imágenes de Habitación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Imágenes de la habitación #<?= htmlspecialchars($habitacion_id) ?></h3>
    <a href="gestionar_habitaciones.php" class="btn btn-secondary mb-3">← Volver</a>

    <div class="row">
        <?php foreach ($imagenes as $img): ?>
            <div class="col-md-3 mb-4">
                <div class="card">
                    <img src="../../../public/<?= htmlspecialchars($img['url_imagen']) ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                    <div class="card-body text-center">
                        <form action="../../controllers/imageController.php" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta imagen?');">
                            <input type="hidden" name="form_type" value="eliminar_imagen">
                            <input type="hidden" name="imagen_id" value="<?= $img['id'] ?>">
                            <input type="hidden" name="habitacion_id" value="<?= $habitacion_id ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
