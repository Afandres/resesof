<?php
session_start();
require_once '../model/config.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reservaId = filter_input(INPUT_POST, 'reserva_id', FILTER_VALIDATE_INT);
    $accion = $_POST['accion'];

    if ($reservaId && in_array($accion, ['confirmar', 'cancelar'])) {
        $nuevoEstado = $accion === 'confirmar' ? 'Confirmada' : 'Cancelada';

        // Cambiar estado de la reserva
        $stmt = $pdo->prepare("UPDATE reservas SET estado_reserva = ? WHERE id = ?");
        $stmt->execute([$nuevoEstado, $reservaId]);

        // Si se confirmó, cambiar el estado de la habitación a 'ocupada'
        if ($accion === 'confirmar') {
            // Obtener el ID de la habitación asociada a esta reserva
            $stmtHabitacion = $pdo->prepare("SELECT habitacion_id FROM reservas WHERE id = ?");
            $stmtHabitacion->execute([$reservaId]);
            $habitacionId = $stmtHabitacion->fetchColumn();

            if ($habitacionId) {
                $stmtUpdateHab = $pdo->prepare("UPDATE habitaciones SET estado = 'Ocupada' WHERE id = ?");
                $stmtUpdateHab->execute([$habitacionId]);
            }
        }

        $_SESSION['mensaje'] = "Reserva {$accion}da correctamente.";
    }
}

header('Location: ../views/containers/admin_reservas.php');
exit;
