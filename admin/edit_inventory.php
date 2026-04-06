<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

$id = $_GET['id'];
$inventory = $conn->query("SELECT * FROM inventory WHERE id=$id")->fetch_assoc();

// Хариуцсан инженер
$engineers = $conn->query("SELECT * FROM users WHERE role='engineer'");

// Эзэмшигч багш
$teachers = $conn->query("SELECT * FROM users WHERE role='teacher'");

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $category = $_POST['category'];
    $location = $_POST['location'];
    $engineer_id = $_POST['engineer_id'] ?: NULL;
    $owner_id = $_POST['owner_id'] ?: NULL;
    $status = $_POST['status'];

    $conn->query("UPDATE inventory SET 
        name='$name', 
        category='$category', 
        location='$location', 
        engineer_id=" . ($engineer_id ?: "NULL") . ",
        owner_id=" . ($owner_id ?: "NULL") . ",
        status='$status' 
        WHERE id=$id");
    header("Location: inventory.php");
}
?>
<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title>Эд хөрөнгө засах</title>
<style>
body { font-family: Arial,sans-serif; margin:0; display:flex; min-height:100vh; background:#f0f2f5; }
/* Sidebar */

.sidebar { width:220px; background:#004080; color:white; display:flex; flex-direction:column; padding-top:20px; }
.sidebar h2{text-align:center;margin-bottom:20px;font-size:18px;}
.sidebar a{text-decoration:none;color:white;padding:12px 20px;margin:5px 10px;border-radius:5px;transition:background-color .3s;}
.sidebar a:hover{background:#0066cc;}
.main-content{flex:1;padding:30px;}
h1{color:#004080;}
form { background:white; padding:20px; border-radius:8px; box-shadow:0 4px 15px rgba(0,0,0,0.1); max-width:500px; }
form input, form select, form button { width:100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc; font-size:14px; }
form button { background:#004080; color:white; border:none; font-weight:bold; cursor:pointer; }
form button:hover { background:#0066cc; }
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
<h1>Эд хөрөнгө засах</h1>

<form method="post">
    <label>Эд хөрөнгийн нэр</label>
    <input type="text" name="name" value="<?= htmlspecialchars($inventory['name']) ?>" required>

    <label>Ангилал</label>
    <input type="text" name="category" value="<?= htmlspecialchars($inventory['category']) ?>">

    <label>Байршил</label>
    <input type="text" name="location" value="<?= htmlspecialchars($inventory['location']) ?>">

    <label>Хариуцсан инженер</label>
    <select name="engineer_id">
        <option value="">Сонгоно уу</option>
        <?php while($row = $engineers->fetch_assoc()): ?>
            <option value="<?= $row['id'] ?>" <?= $row['id']==$inventory['engineer_id']?'selected':'' ?>>
                <?= htmlspecialchars($row['name']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Эзэмшигч багш</label>
    <select name="owner_id">
        <option value="">Сонгоно уу</option>
        <?php while($row = $teachers->fetch_assoc()): ?>
            <option value="<?= $row['id'] ?>" <?= $row['id']==$inventory['owner_id']?'selected':'' ?>>
                <?= htmlspecialchars($row['name']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Статус</label>
    <select name="status">
        <option value="Идэвхтэй" <?= $inventory['status']=='Идэвхтэй'?'selected':'' ?>>Идэвхтэй</option>
        <option value="Эвдэрсэн" <?= $inventory['status']=='Эвдэрсэн'?'selected':'' ?>>Эвдэрсэн</option>
        <option value="Засвард орсон" <?= $inventory['status']=='Засвард орсон'?'selected':'' ?>>Засвард орсон</option>
    </select>

    <button type="submit" name="update">Шинэчлэх</button>
</form>
</div>
</body>
</html>
