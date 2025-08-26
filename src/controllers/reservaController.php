<?php
session_start();
require_once '../model/config.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: ../views/auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Método no permitido.');
}

// Cancelación de reserva por parte del usuario
if (isset($_POST['accion']) && $_POST['accion'] === 'cancelar') {
    $reservaId = filter_input(INPUT_POST, 'reserva_id', FILTER_VALIDATE_INT);
    $usuarioId = $_SESSION['usuario']['id'];

    if ($reservaId) {
        $stmt = $pdo->prepare("UPDATE reservas SET estado_reserva = 'Cancelada' WHERE id = ? AND usuario_id = ?");
        $stmt->execute([$reservaId, $usuarioId]);
        $_SESSION['mensaje'] = "Reserva cancelada correctamente.";
    } else {
        $_SESSION['error_reserva'] = "ID de reserva inválido.";
    }

    header('Location: ../views/containers/gestion_cliente.php');
    exit;
}

// ----------------------------
// Crear nueva reserva
// ----------------------------

$habitacionId     = filter_input(INPUT_POST, 'habitacion_id', FILTER_VALIDATE_INT);
$fechaEntrada     = $_POST['fecha_entrada'] ?? null;
$fechaSalida      = $_POST['fecha_salida'] ?? null;
$numHuespedes     = filter_input(INPUT_POST, 'num_huespedes', FILTER_VALIDATE_INT);
$comentarios      = trim($_POST['comentarios'] ?? '');
$metodoPagoId     = filter_input(INPUT_POST, 'metodo_pago_id', FILTER_VALIDATE_INT);
$usuarioId        = $_SESSION['usuario']['id'];

// Validar campos
if (!$habitacionId || !$fechaEntrada || !$fechaSalida || !$numHuespedes || !$metodoPagoId) {
    $_SESSION['error_reserva'] = "Por favor, completa todos los campos requeridos correctamente.";
    header("Location: ../views/containers/reservar.php?habitacion_id=$habitacionId");
    exit;
}

// Validar fechas
if ($fechaEntrada >= $fechaSalida) {
    $_SESSION['error_reserva'] = "La fecha de salida debe ser posterior a la de entrada.";
    header("Location: ../views/containers/reservar.php?habitacion_id=$habitacionId");
    exit;
}

// Verificar si la habitación existe y está activa
$stmt = $pdo->prepare("SELECT * FROM habitaciones WHERE id = ? AND is_active = 1");
$stmt->execute([$habitacionId]);
$habitacion = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$habitacion) {
    $_SESSION['error_reserva'] = "La habitación seleccionada no está disponible.";
    header("Location: ../views/containers/reservar.php?habitacion_id=$habitacionId");
    exit;
}

// Verificar si la habitación ya está reservada en el rango de fechas
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM reservas
    WHERE habitacion_id = ? AND estado_reserva = 'Confirmada'
    AND (
        (fecha_entrada <= ? AND fecha_salida > ?) OR
        (fecha_entrada < ? AND fecha_salida >= ?) OR
        (fecha_entrada >= ? AND fecha_salida <= ?)
    )
");
$stmt->execute([
    $habitacionId,
    $fechaEntrada, $fechaEntrada,
    $fechaSalida, $fechaSalida,
    $fechaEntrada, $fechaSalida
]);

if ($stmt->fetchColumn() > 0) {
    $_SESSION['error_reserva'] = "La habitación ya está reservada para esas fechas.";
    header("Location: ../views/containers/reservar.php?habitacion_id=$habitacionId");
    exit;
}

// Insertar la reserva
$stmt = $pdo->prepare("
    INSERT INTO reservas (usuario_id, habitacion_id, fecha_entrada, fecha_salida, num_huespedes, comentarios, estado_reserva, metodo_pago_id)
    VALUES (?, ?, ?, ?, ?, ?, 'Pendiente', ?)
");
$stmt->execute([
    $usuarioId,
    $habitacionId,
    $fechaEntrada,
    $fechaSalida,
    $numHuespedes,
    $comentarios,
    $metodoPagoId
]);

$_SESSION['mensaje'] = "Reserva realizada correctamente. En espera de confirmación.";
header('Location: ../views/containers/gestion_cliente.php');
exit;
