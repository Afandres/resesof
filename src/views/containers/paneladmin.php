<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include('../layouts/navbar_admin.php'); ?>


<div class="container mt-4">
    <div class="row g-4">
        <!-- Registrar habitación -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">Registrar Habitación</div>
                <div class="card-body">
                    <p>Agrega nuevas habitaciones al sistema.</p>
                    <a href="gestionar_habitaciones.php" class="btn btn-success">Gestionar Habitaciones</a>
                </div>
            </div>
        </div>

        <!-- Gestionar reservaciones -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">Gestionar Reservas</div>
                <div class="card-body">
                    <p>Ver y aprobar/cancelar reservaciones de los clientes.</p>
                    <a href="admin_reservas.php" class="btn btn-warning text-dark">Gestionar</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
