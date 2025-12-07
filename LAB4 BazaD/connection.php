<?php
$servername = "localhost";
$username = "festuser";
$password = "fest1234";
$database = "festival";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Помилка підключення: " . $conn->connect_error);
} else {
    echo "✅ Підключення до бази даних успішне!";
}
?>