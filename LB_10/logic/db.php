<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

define('DB_HOST', 'localhost');
define('DB_NAME', 'dontsov_site');
define('DB_USER', 'products_admin');   // змінити під свої налаштування
define('DB_PASS', 'admin123');
define('DB_CHAR', 'utf8mb4');

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_error) {
    die('<p style="color:red">Помилка підключення до БД: ' . $mysqli->connect_error . '</p>');
}
$mysqli->set_charset(DB_CHAR);
