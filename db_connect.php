<?php
$servername = "localhost";
$username = "root";
$password = ""; // Laragon ปกติไม่มีรหัสผ่าน
$dbname = "i_insure_db"; // ชื่อฐานข้อมูลที่เราเพิ่งสร้าง

// สร้างการเชื่อมต่อ
$conn = mysqli_connect($servername, $username, $password, $dbname);

// เช็คการเชื่อมต่อ
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// ตั้งค่าให้รองรับภาษาไทย
mysqli_set_charset($conn, "utf8mb4");
?>