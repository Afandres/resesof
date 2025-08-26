<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../../model/config.php';

$usuarioId = $_SESSION['usuario']['id'];

// Consulta actualizada SIN la tabla pagos
$stmt = $pdo->prepare("
    SELECT r.*, h.tipo, h.descripcion,
        (SELECT url_imagen FROM imagenes_habitaciones WHERE habitacion_id = h.id LIMIT 1) AS url_imagen,
        p.nombre AS metodo_pago
    FROM reservas r
    JOIN habitaciones h ON r.habitacion_id = h.id
    LEFT JOIN metodos_pago p ON r.metodo_pago_id = p.id
    WHERE r.usuario_id = ? AND r.deleted_at IS NULL
    ORDER BY r.created_at DESC
");

$stmt->execute([$usuarioId]);
$reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Reservas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include('../layouts/navbar_cliente.php'); ?>

<div class="container py-5">
    <h1 class="mb-4">Mis Reservas</h1>

    <?php if (empty($reservas)): ?>
        <div class="alert alert-info">No tienes reservas registradas.</div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 g-4">
            <?php foreach ($reservas as $reserva): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <img src="../../../public/<?= htmlspecialchars($reserva['url_imagen'] ?: 'https://via.placeholder.com/400x250') ?>"
                             class="card-img-top img-fluid" alt="Imagen habitación" style="height: 220px; object-fit: cover;">

                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($reserva['tipo']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($reserva['descripcion']) ?></p>
                            <p class="mb-1"><strong>Entrada:</strong> <?= $reserva['fecha_entrada'] ?></p>
                            <p class="mb-1"><strong>Salida:</strong> <?= $reserva['fecha_salida'] ?></p>
                            <p class="mb-1"><strong>Método de pago:</strong> <?= htmlspecialchars($reserva['metodo_pago'] ?? 'No registrado') ?></p>
                            <p class="mb-1"><strong>Estado:</strong>
                                <?php if ($reserva['estado_reserva'] === 'Confirmada'): ?>
                                    <span class="badge bg-success">Confirmada</span>
                                <?php elseif ($reserva['estado_reserva'] === 'Pendiente'): ?>
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                <?php elseif ($reserva['estado_reserva'] === 'Cancelada'): ?>
                                    <span class="badge bg-danger">Cancelada</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= htmlspecialchars($reserva['estado_reserva']) ?></span>
                                <?php endif; ?>
                            </p>
                            <p class="mb-2"><strong>Valor total:</strong> $<?= number_format($reserva['valor_total'], 0, ',', '.') ?></p>

                            <?php if (in_array($reserva['estado_reserva'], ['Confirmada', 'Pendiente'])): ?>
                                <form action="../../controllers/reservaController.php" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas cancelar esta reserva?');">
                                    <input type="hidden" name="accion" value="cancelar">
                                    <input type="hidden" name="reserva_id" value="<?= $reserva['id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Cancelar reserva</button>
                                </form>
                            <?php endif; ?>
                        </div>

                        <div class="card-footer text-muted small">
                            Reserva realizada el <?= date('d/m/Y H:i', strtotime($reserva['created_at'])) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
