<?php
session_start();
require_once '../../model/config.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$stmt = $pdo->query("
    SELECT r.*, u.nombre_completo AS nombre_usuario, h.tipo AS tipo_habitacion, m.nombre AS metodo_pago
    FROM reservas r
    JOIN usuarios u ON r.usuario_id = u.id
    JOIN habitaciones h ON r.habitacion_id = h.id
    LEFT JOIN metodos_pago m ON r.metodo_pago_id = m.id
    WHERE r.deleted_at IS NULL
    ORDER BY r.created_at DESC
");
$reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Reservas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include('../layouts/navbar_admin.php'); ?>

<div class="container py-5">
    <h1 class="mb-4">Gestión de Reservas</h1>

    <?php if (empty($reservas)): ?>
        <div class="alert alert-info">No hay reservas registradas.</div>
    <?php else: ?>
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Habitación</th>
                    <th>Entrada</th>
                    <th>Salida</th>
                    <th>Método de Pago</th>
                    <th>Estado Reserva</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservas as $reserva): ?>
                    <tr>
                        <td><?= $reserva['id'] ?></td>
                        <td><?= htmlspecialchars($reserva['nombre_usuario']) ?></td>
                        <td><?= htmlspecialchars($reserva['tipo_habitacion']) ?></td>
                        <td><?= $reserva['fecha_entrada'] ?></td>
                        <td><?= $reserva['fecha_salida'] ?></td>
                        <td><?= htmlspecialchars($reserva['metodo_pago'] ?? 'N/A') ?></td>
                        <td><?= $reserva['estado_reserva'] ?></td>
                        <td>
                            <form action="../../controllers/adminreservaController.php" method="POST" class="d-flex gap-1">
                                <input type="hidden" name="reserva_id" value="<?= $reserva['id'] ?>">
                                <button name="accion" value="confirmar" class="btn btn-success btn-sm"
                                    <?= $reserva['estado_reserva'] === 'Confirmada' ? 'disabled' : '' ?>>
                                    Confirmar
                                </button>
                                <button name="accion" value="cancelar" class="btn btn-danger btn-sm"
                                    <?= $reserva['estado_reserva'] === 'Cancelada' ? 'disabled' : '' ?>>
                                    Cancelar
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
