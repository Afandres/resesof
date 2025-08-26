<?php
require '../../model/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $doc = trim($_POST['doc']);
    $nacionalidad = trim($_POST['nacionalidad']);
    $correo = trim($_POST['correo']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = 'admin, cliente'; // Por defecto, el rol es cliente
    $telefono = trim($_POST['telefono']);
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $direccion = trim($_POST['direccion']);
    $idioma_preferido = trim($_POST['idioma_preferido']);

    // Asignación automática de rol: el primer usuario será admin
    $check = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
    $rol = $check == 0 ? 'admin' : 'cliente';

    try {
        // Validar si ya existe el correo
        $stm = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ?");
        $stm->execute([$correo]);
        if ($stm->fetchColumn() > 0) {
            echo "<script>alert('Este correo ya está registrado'); window.location.href='../../views/auth/register.php';</script>";
            exit;
        }

        // Insertar el nuevo usuario
        $stm = $pdo->prepare("INSERT INTO usuarios(nombre_completo, identificacion, nacionalidad, email, password, rol, telefono, fecha_nacimiento, direccion, idioma_preferido) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stm->execute([$nombre, $doc, $nacionalidad, $correo, $password, $rol, $telefono, $fecha_nacimiento, $direccion, $idioma_preferido]);

        // Redirigir a login
        header("Location: ../../views/auth/login.php");
        exit;

    } catch (PDOException $e) {
        echo "ERROR AL CREAR USUARIO: " . htmlspecialchars($e->getMessage());
    }
}
?>
<a href="../../views/auth/login.php"></a>
<?php include '../../views/layouts/controllers/footerController.php'; ?>
