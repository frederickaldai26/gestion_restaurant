<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "gestion_restaurant_2026";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksyon echwe: " . $conn->connect_error);
}
// Pou nou ka itilize aksan ak karaktè espesyal yo byen
$conn->set_charset("utf8");
?>