<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "eagle_db";

// เชื่อมต่อฐานข้อมูล
$conn = mysqli_connect($host, $user, $password, $dbname);

// เช็กว่าเชื่อมติดไหม
if (!$conn) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . mysqli_connect_error());
}
?>