<?php 

$host = '127.0.0.1';
$port = '3320';
$dbname = 'resesoft';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<script>
    console.log('conexion exitosa');
    </script>";
} catch (\PDOException $e) {
    echo "<script>
    console.log('conexion fallida: " . $e->getMessage() . "');
    </script>";
    die();
}
?>