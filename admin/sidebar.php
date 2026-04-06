<?php
// Админ хэрэглэгчийн хандалт шалгах
if(!isset($_SESSION)) session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
?>
<div class="sidebar">
    
<div class="sidebar-header">
        <img src="../uploads/logo.png" alt="Лого" class="sidebar-logo">
        <h2>Админ</h2>
    </div>
    <a href="dashboard.php">Dashboard</a>
    <a href="users.php">Хэрэглэгчид</a>
    <a href="departments.php">Салбар/Сургууль</a>
    <a href="inventory.php">Эд хөрөнгө</a>
    <a href="request_inventory.php">Актлах хүсэлтүүд</a>
    <a href="report.php">Тайлан</a>
    <a href="../logout.php">Гарах</a>
</div>
