<?php
$host = 'db';
$db   = 'final_db_67713056'; // 👈 ใส่รหัสของคุณตรงนี้ให้ถูกต้อง
$user = 'root';
$pass = 'root_password';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
     $pdo = new PDO($dsn, $user, $pass);
     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (\PDOException $e) {
     // ถ้ายัง Error ให้ลองเปลี่ยนบรรทัดนี้เป็น echo $e->getMessage(); เพื่อดูสาเหตุที่แท้จริง
     die("การเชื่อมต่อฐานข้อมูลล้มเหลว: " . $e->getMessage());
}
?>