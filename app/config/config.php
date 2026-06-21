<?php
define('host', 'localhost');
define('DB_NAME', 'mi_biblioteca');
define('user', 'root');
define('pass', '');
define('JWT_SECRET', 'elmajisterioPidePermiso');

try {
    $pdo = new PDO("mysql:host=" . host . ";dbname=" . DB_NAME . ";charset=utf8", user, pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "`");
    $pdo->exec("USE `" . DB_NAME . "`");
    if ($pdo->query("SHOW TABLES LIKE 'escritores'")->rowCount() === 0) {
        $pdo->exec(file_get_contents(__DIR__ . '/../../db/mi_biblioteca.sql'));
    }
} catch (PDOException $e) {

    error_log("Error de conexión a DB: " . $e->getMessage());
    die('Error interno del servidor. No se pudo conectar a la base de datos.');
}