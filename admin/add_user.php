<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = $_POST['password']; // Хэрэв hash хийх бол password_hash($password, PASSWORD_DEFAULT)

    $conn->query("INSERT INTO users (name,email,role,password) VALUES ('$name','$email','$role','$password')");
    header("Location: users.php");
}
?>

<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title>Шинэ хэрэглэгч нэмэх</title>
<style>
body { font-family: Arial, sans-serif; margin: 0; display: flex; min-height: 100vh; background-color: #f0f2f5; }

/* Sidebar */
.sidebar { width: 220px; background-color: #004080; color: white; display: flex; flex-direction: column; padding-top: 20px; }
.sidebar h2 { text-align: center; margin-bottom: 20px; font-size: 18px; }
.sidebar a { text-decoration: none; color: white; padding: 12px 20px; margin: 5px 10px; border-radius: 5px; transition: background-color 0.3s; }
.sidebar a:hover { background-color: #0066cc; }

/* Main content */
.main-content { flex: 1; padding: 30px; }
h1 { color: #004080; }
.sidebar-header {
    text-align: center;
    margin-bottom: 20px;
}
.sidebar-logo {
    width: 100px;       /* Логоны өргөн */
    height: auto;       /* Автомат өндөр */
    margin-bottom: 10px; /* Толгойн текстээс зай */
    border-radius: 8px;  /* Хүсвэл булан тойргоор */
    border: 2px solid #fff; /* Хүсвэл хүрээ */
}

form { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); max-width: 400px; }
form input, form select, form button { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #ccc; font-size: 14px; }
form button { background-color: #004080; color: white; font-weight: bold; cursor: pointer; border: none; }
form button:hover { background-color: #0066cc; }

</style>
</head>
<body>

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

<div class="main-content">
<h1>Шинэ хэрэглэгч нэмэх</h1>

<form method="post">
    <input type="text" name="name" placeholder="Нэр" required>
    <input type="email" name="email" placeholder="И-мэйл" required>
    <select name="role" required>
        <option value="admin">Админ</option>
        <option value="engineer">Инженер</option>
        <option value="user">Энгийн</option>
    </select>
    <input type="password" name="password" placeholder="Нууц үг" required>
    <button type="submit" name="add">Нэмэх</button>
</form>

</div>
</body>
</html>
