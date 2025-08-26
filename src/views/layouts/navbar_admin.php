<?php
if (!isset($_SESSION['usuario'])) {
    header('Location: ../auth/login.php');
    exit;
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="../../../index.php">RESESOFT | Administrador</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin" aria-controls="navbarAdmin" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarAdmin">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <!-- Accesos directos -->
                <li class="nav-item">
                    <a class="nav-link" href="gestionar_habitaciones.php">Gestionar Habitaciones</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin_reservas.php">Gestionar Reservas</a>
                </li>
            </ul>

            <!-- Usuario y Cerrar sesión -->
            <span class="navbar-text me-3">
                Bienvenido, <strong><?= $_SESSION['nombre'] ?></strong>
            </span>
            <a href="../auth/logout.php" class="btn btn-outline-light">Cerrar Sesión</a>
        </div>
    </div>
</nav>