<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

// Инженер сонгох жагсаалт
$engineers = $conn->query("SELECT * FROM users WHERE role='engineer'");

// Салбар/сургууль сонгох жагсаалт
$departments = $conn->query("SELECT * FROM departments");

// Багш/эзэмшигч сонгох жагсаалт (user role = teacher эсвэл user)
$owners = $conn->query("SELECT * FROM users WHERE role='user' OR role='teacher'");

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $category = $_POST['category'];
    $location = $_POST['location'];
    $engineer_id = $_POST['engineer_id'] ?: NULL;
    $status = $_POST['status'];
    $department_id = $_POST['department_id'];
    $owner_id = $_POST['owner_id'] ?: NULL;

    $conn->query("INSERT INTO inventory (name, category, location, engineer_id, status, department_id, owner_id) 
        VALUES ('$name','$category','$location','$engineer_id','$status','$department_id','$owner_id')");
    header("Location: inventory.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title>Шинэ эд хөрөнгө нэмэх</title>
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

form input, form select, form button {
    padding: 10px;
    margin: 5px 0;
    width: 100%;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-size: 14px;
}
form button {
    background-color: #004080;
    color: white;
    font-weight: bold;
    cursor: pointer;
    border: none;
}
form button:hover { background-color: #0066cc; }
</style>
</head>
<body>

<div class="sidebar">
    <h2>Админ</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="users.php">Хэрэглэгчид</a>
    <a href="departments.php">Салбар/Сургууль</a>
    <a href="inventory.php">Эд хөрөнгө</a>
    <a href="../reports/report.php">Тайлан</a>
    <a href="../logout.php">Гарах</a>
</div>

<div class="main-content">
<h1>Шинэ эд хөрөнгө нэмэх</h1>

<form method="post">
    <input type="text" name="name" placeholder="Эд хөрөнгийн нэр" required>

    <!-- Ангилал сонгох -->
    <select name="category" required>
        <option value="">Ангилал сонгоно уу</option>
        <option value="Компьютер">Компьютер</option>
        <option value="Проектор">Проектор</option>
        <option value="Ухаалаг дэлгэц">Ухаалаг дэлгэц</option>
        <option value="WiFi төхөөрөмж">WiFi төхөөрөмж</option>
        <option value="Сүлжээний төхөөрөмж">Сүлжээний төхөөрөмж</option>
    </select>

    <input type="text" name="location" placeholder="Байршил">

    <!-- Салбар/сургууль сонгох -->
    <select name="department_id" required>
        <option value="">Салбар/Сургууль сонгоно уу</option>
        <?php while($dep = $departments->fetch_assoc()){ ?>
            <option value="<?= $dep['id'] ?>"><?= htmlspecialchars($dep['name']) ?></option>
        <?php } ?>
    </select>

    <!-- Инженер сонгох -->
    <select name="engineer_id">
        <option value="">Хариуцсан инженер сонгоно уу</option>
        <?php while($row = $engineers->fetch_assoc()){ ?>
            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
        <?php } ?>
    </select>

    <!-- Эзэмшигч багш сонгох -->
    <select name="owner_id">
        <option value="">Эзэмшигч багш сонгоно уу</option>
        <?php while($owner = $owners->fetch_assoc()){ ?>
            <option value="<?= $owner['id'] ?>"><?= htmlspecialchars($owner['name']) ?></option>
        <?php } ?>
    </select>

    <!-- Статус -->
    <select name="status" required>
        <option value="Идэвхтэй">Идэвхтэй</option>
        <option value="Эвдэрсэн">Эвдэрсэн</option>
        <option value="Засвард орсон">Засвард орсон</option>
    </select>

    <button type="submit" name="add">Нэмэх</button>
</form>
</div>
</body>
</html>
