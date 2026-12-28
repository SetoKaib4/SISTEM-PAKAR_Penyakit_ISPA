<?php

$db_host = 'localhost';
$db_port = '5432';
$db_name = 'SISTEM-PAKAR_Penyakit_ISPA';
$db_user = 'postgres';
$db_pass = getenv('DB_PASS') ?: 'Tehgelas123';   // ganti 'Tehgelas123' dengan password posgre

try {
    $db = new PDO("pgsql:host=$db_host;port=$db_port;dbname=$db_name", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
}
