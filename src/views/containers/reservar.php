<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../../model/config.php';

$habitacionId = $_POST['habitacion_id'] ?? null;
if (!$habitacionId) {
    die("No se especificó ninguna habitación para reservar.");
}

$stmt = $pdo->prepare("SELECT * FROM habitaciones WHERE id = ? AND is_active = 1");
$stmt->execute([$habitacionId]);
$habitacion = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$habitacion) {
    die("Habitación no encontrada o no disponible.");
}

// Cargar métodos de pago activos
$metodosPagoStmt = $pdo->query("SELECT * FROM metodos_pago WHERE is_active = 1");
$metodosPago = $metodosPagoStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reservar Habitación - Hotel Resesof</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function calcularDiasYTotal() {
            const entrada = document.getElementById('fecha_entrada').value;
            const salida = document.getElementById('fecha_salida').value;
            const precio = parseFloat(<?= $habitacion['precio_por_noche'] ?>);
            if (entrada && salida) {
                const fechaInicio = new Date(entrada);
                const fechaFin = new Date(salida);
                const diferenciaMs = fechaFin - fechaInicio;
                const dias = diferenciaMs / (1000 * 60 * 60 * 24);
                if (dias > 0) {
                    document.getElementById('dias_reserva').value = dias;
                    document.getElementById('total').value = (dias * precio).toFixed(2);
                } else {
                    document.getElementById('dias_reserva').value = '';
                    document.getElementById('total').value = '';
                }
            }
        }
    </script>
</head>
<body>
<?php include('../layouts/navbar_cliente.php'); ?>
<div class="container py-5">
    <h1>Reservar Habitación</h1>
    <h3><?= htmlspecialchars($habitacion['tipo']) ?> - $<?= number_format($habitacion['precio_por_noche'], 0, ',', '.') ?> por noche</h3>

    <?php if (!empty($_SESSION['error_reserva'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error_reserva']; unset($_SESSION['error_reserva']); ?></div>
    <?php endif; ?>

    <form action="../../controllers/reservaController.php" method="POST" class="mt-4">
        <input type="hidden" name="habitacion_id" value="<?= $habitacionId ?>">

        <div class="mb-3">
            <label for="fecha_entrada" class="form-label">Fecha de Entrada</label>
            <input type="date" name="fecha_entrada" id="fecha_entrada" class="form-control" required onchange="calcularDiasYTotal()">
        </div>

        <div class="mb-3">
            <label for="fecha_salida" class="form-label">Fecha de Salida</label>
            <input type="date" name="fecha_salida" id="fecha_salida" class="form-control" required onchange="calcularDiasYTotal()">
        </div>

        <div class="mb-3">
            <label for="num_huespedes" class="form-label">Número de Huéspedes</label>
            <input type="number" name="num_huespedes" id="num_huespedes" class="form-control" required min="1">
        </div>

        <div class="mb-3">
            <label for="metodo_pago_id" class="form-label">Método de Pago</label>
            <select name="metodo_pago_id" id="metodo_pago_id" class="form-control" required>
                <option value="">Seleccione un método</option>
                <?php foreach ($metodosPago as $metodo): ?>
                    <option value="<?= $metodo['id'] ?>"><?= htmlspecialchars($metodo['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3" id="detalle_pago_container" style="display: none;">
            <label class="form-label">Información del Método de Pago</label>
            <div class="alert alert-info" id="detalle_pago_text"></div>
        </div>

        <div class="mb-3">
            <label for="comentarios" class="form-label">Comentarios (opcional)</label>
            <textarea name="comentarios" id="comentarios" class="form-control" rows="3"></textarea>
        </div>

        <input type="hidden" name="dias_reserva" id="dias_reserva">
        <div class="mb-3">
            <label for="total" class="form-label">Total Estimado ($)</label>
            <input type="text" id="total" class="form-control" readonly>
        </div>

        <button type="submit" class="btn btn-primary w-100">Confirmar Reserva</button>
    </form>
</div>
</body>
<script>
    function mostrarDetallePago() {
        const metodo = document.getElementById('metodo_pago_id').value;
        const detalleContainer = document.getElementById('detalle_pago_container');
        const detalleText = document.getElementById('detalle_pago_text');

        let detalle = '';

        switch (metodo) {
            case '1': // Transferencia
                detalle = `Banco Bancolombia<br>
                           Cuenta Ahorros: <strong>1234567890</strong><br>
                           A nombre de: <strong>Hotel Resesof S.A.S</strong><br>
                           NIT: 900123456-7`;
                break;
            case '2': // Tarjeta de crédito
                detalle = `Aceptamos Visa, MasterCard y American Express.<br>
                           Puedes pagar en recepción o solicitar un link de pago seguro.`;
                break;
            default:
                detalle = '';
        }

        if (detalle) {
            detalleText.innerHTML = detalle;
            detalleContainer.style.display = 'block';
        } else {
            detalleContainer.style.display = 'none';
        }
    }
</script>

</html>
