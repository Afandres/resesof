<?php
// --- CONTROLADOR habitacionController.php ---
require_once '../model/config.php';


// Registrar una nueva habitación
$formType = $_POST['form_type'] ?? '';

if ($formType === 'habitacion') {
    $numero = $_POST['numero_habitacion'];
    $tipo = $_POST['tipo'];
    $capacidad = $_POST['capacidad'];
    $capacidad_maxima = $_POST['capacidad_maxima'];
    $precio = $_POST['precio_por_noche'];
    $estado = $_POST['estado'];
    $descripcion = $_POST['descripcion'];
    $amenidades = isset($_POST['amenidades']) ? $_POST['amenidades'] : [];

    // Insertar habitación
    $stmt = $pdo->prepare("INSERT INTO habitaciones (numero_habitacion, tipo, capacidad, capacidad_maxima, precio_por_noche, estado, descripcion, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
    $stmt->execute([$numero, $tipo, $capacidad, $capacidad_maxima, $precio, $estado, $descripcion]);
    $habitacion_id = $pdo->lastInsertId();

    // Insertar amenidades
    if (!empty($amenidades)) {
        $stmtAmen = $pdo->prepare("INSERT INTO habitaciones_amenities (habitacion_id, amenity_id) VALUES (?, ?)");
        foreach ($amenidades as $idAmenity) {
            $stmtAmen->execute([$habitacion_id, $idAmenity]);
        }
    }

    $carpetaDestino = __DIR__ . '/../../public/img/habitaciones/';
if (!file_exists($carpetaDestino)) {
    mkdir($carpetaDestino, 0777, true);
}

foreach ($_FILES['imagenes']['tmp_name'] as $index => $tmpName) {
    $error = $_FILES['imagenes']['error'][$index];
    if ($error !== UPLOAD_ERR_OK) {
        error_log("Error en la subida del archivo: $error");
        continue;
    }

    $nombreArchivo = basename($_FILES['imagenes']['name'][$index]);
    $rutaCompleta = $carpetaDestino . uniqid() . "_" . $nombreArchivo;

    if (move_uploaded_file($tmpName, $rutaCompleta)) {
        $rutaBD = 'img/habitaciones/' . basename($rutaCompleta);
        $stmtImg = $pdo->prepare("INSERT INTO imagenes_habitaciones (habitacion_id, url_imagen) VALUES (?, ?)");
        $stmtImg->execute([$habitacion_id, $rutaBD]);
    } else {
        error_log("Error al mover archivo a $rutaCompleta");
        var_dump(error_get_last());
        exit;
    }
}



    header("Location: ../views/containers/gestionar_habitaciones.php");
    exit;
} elseif ($formType === 'amenidad') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];

    $stmt = $pdo->prepare("INSERT INTO amenities (nombre, descripcion) VALUES (?, ?)");
    $stmt->execute([$nombre, $descripcion]);

    header("Location: ../views/containers/gestionar_habitaciones.php");
    exit;
} elseif ($formType === 'editar_habitacion') {
    $habitacion_id = $_POST['habitacion_id'];
    $numero = $_POST['numero_habitacion'];
    $tipo = $_POST['tipo'];
    $capacidad = $_POST['capacidad'];
    $capacidad_maxima = $_POST['capacidad_maxima'];
    $precio = $_POST['precio_por_noche'];
    $estado = $_POST['estado'];
    $descripcion = $_POST['descripcion'];
    $amenidades = isset($_POST['amenidades']) ? $_POST['amenidades'] : [];

    // Actualizar datos principales
    $stmt = $pdo->prepare("UPDATE habitaciones SET numero_habitacion = ?, tipo = ?, capacidad = ?, capacidad_maxima = ?, precio_por_noche = ?, estado = ?, descripcion = ? WHERE id = ?");
    $stmt->execute([$numero, $tipo, $capacidad, $capacidad_maxima, $precio, $estado, $descripcion, $habitacion_id]);

    // Eliminar amenidades existentes
    $stmtDel = $pdo->prepare("DELETE FROM habitaciones_amenities WHERE habitacion_id = ?");
    $stmtDel->execute([$habitacion_id]);

    // Insertar nuevas amenidades
    if (!empty($amenidades)) {
        $stmtAmen = $pdo->prepare("INSERT INTO habitaciones_amenities (habitacion_id, amenity_id) VALUES (?, ?)");
        foreach ($amenidades as $idAmenity) {
            $stmtAmen->execute([$habitacion_id, $idAmenity]);
        }
    }

    // Subir nuevas imágenes (opcional)
    if (!empty($_FILES['imagenes']['tmp_name'][0])) {
        $carpetaDestino = __DIR__ . '/../../public/img/habitaciones/';
        if (!file_exists($carpetaDestino)) {
            mkdir($carpetaDestino, 0777, true);
        }

        foreach ($_FILES['imagenes']['tmp_name'] as $index => $tmpName) {
            $nombreArchivo = basename($_FILES['imagenes']['name'][$index]);
            $rutaCompleta = $carpetaDestino . uniqid() . "_" . $nombreArchivo;
            if (move_uploaded_file($tmpName, $rutaCompleta)) {
                $rutaBD = 'img/habitaciones/' . basename($rutaCompleta);
                $stmtImg = $pdo->prepare("INSERT INTO imagenes_habitaciones (habitacion_id, url_imagen) VALUES (?, ?)");
                $stmtImg->execute([$habitacion_id, $rutaBD]);
            }
        }
    }

    header("Location: ../views/containers/gestionar_habitaciones.php");
    exit;
}

// Eliminar habitación
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $stmt = $pdo->prepare("UPDATE habitaciones SET is_active = 0 WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: ../views/containers/gestionar_habitaciones.php");
    exit;
}
