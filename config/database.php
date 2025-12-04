<?php
require_once __DIR__ . '/config.php';

$mysqldb = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqldb->connect_error) {
    die("Error de conexión: " . $mysqldb->connect_error);
}

$mysqldb->set_charset("utf8");
?>