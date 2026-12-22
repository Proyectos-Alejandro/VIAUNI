<?php
$host = 'localhost';
$dbname = 'proyecto_intermodular';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage()); // EL DETALLE SOLO SE GUARDA EN EL LOG DEL SERVIDOR //
    die("Error en la conexión con la base de datos.");
}
?>

