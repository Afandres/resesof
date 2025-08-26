<?php
require '../../model/config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recibir los datos del formulario
    $correo = $_POST['correo'] ?? '';
    $password = $_POST['password'] ?? '';

    // Verificar que se recibió un correo y una contraseña
    if (empty($correo) || empty($password)) {
        echo "<script>alert('Correo o contraseña vacíos'); window.location.href='../../views/auth/login.php';</script>";
        exit;
    }

    // Buscar el usuario por correo
    $stm = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stm->execute([$correo]);
    $usuario = $stm->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        // Verificar la contraseña con password_verify()
        if (password_verify($password, $usuario['password'])) {
            // Iniciar sesión
            $_SESSION['usuario'] = $usuario;
            $_SESSION['nombre'] = $usuario['nombre_completo'];
            $rol = strtolower(trim($usuario['rol'] ?? ''));
            $_SESSION['rol'] = $rol;

            if (isset($_SESSION['habitacion_a_reservar'])) {
                header('Location: ../../views/containers/reservar.php');
                exit;
            }

            // Redirigir según el rol
            if ($rol === 'admin') {
                header("Location: ../../views/containers/paneladmin.php");
                exit;
            } elseif ($rol === 'cliente') {
                header("Location: ../../views/containers/panelcliente.php");
                exit;
            } else {
                echo "<script>alert('Rol desconocido: " . htmlspecialchars($rol) . "'); window.location.href='../../views/auth/login.php';</script>";
                exit;
            }
        } else {
            echo "<script>alert('Contraseña incorrecta'); window.location.href='../../views/auth/login.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Correo no registrado'); window.location.href='../../views/auth/login.php';</script>";
        exit;
    }
}


?>
