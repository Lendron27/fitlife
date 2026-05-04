<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'fitlife');
define('DB_USER', 'root');
define('DB_PASS', 'mysql'); // Password AMPPS
define('ADMIN_EMAIL', 'admin@palestra.it');
define('ADMIN_PASSWORD', 'Admin123'); // password in chiaro per il prototipo

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Errore di connessione al database: " . $e->getMessage());
}
?>