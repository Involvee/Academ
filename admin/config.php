<?php 

$host = "localhost";     // адрес сервера
$user = "root";          // имя пользователя
$pass = "";              // пароль
$db = "academ";

// Подключение к базе
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}