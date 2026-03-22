<?php
$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname = "firechicken"; 

// สร้างการเชื่อมต่อแบบ Procedural
$conn = mysqli_connect($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// ตั้งค่าให้รองรับภาษาไทย
mysqli_set_charset($conn, "utf8");
?>