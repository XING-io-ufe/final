<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

// Бүх салбарууд
$departments = $conn->query("SELECT * FROM departments ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title>Эд хөрөнгө удирдах</title>
<style>
body { font-family: Arial, sans-serif; margin:0; display:flex; min-height:100vh; background:#f0f2f5; }
/* Sidebar */
.sidebar { width:220px; background:#004080; color:white; display:flex; flex-direction:column; padding-top:20px; }
.sidebar h2{text-align:center;margin-bottom:20px;font-size:18px;}
.sidebar a{text-decoration:none;color:white;padding:12px 20px;margin:5px 10px;border-radius:5px;transition:background-color .3s;}
.sidebar a:hover{background:#0066cc;}
.main-content{flex:1;padding:30px;}
.department-list{display:flex;flex-wrap:wrap;gap:20px;}
.department{width:180px;text-align:center;}
.department img{width:150px;height:150px;object-fit:cover;border-radius:8px;border:2px solid #ccc;transition:transform .3s;}
.department img:hover{transform:scale(1.05); border-color:#004080;}
.department a{text-decoration:none;color:#004080;font-weight:bold;display:block;margin-top:5px;}
.add-inventory{display:inline-block;margin-bottom:15px;padding:10px 15px;background:#004080;color:white;text-decoration:none;border-radius:5px;}
.add-inventory:hover{background:#0066cc;}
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
<h1>Салбар/Сургууль</h1>
<a href="add_inventory.php" class="add-inventory">Шинэ эд хөрөнгө нэмэх</a>

<div class="department-list">
<?php while($dep = $departments->fetch_assoc()): ?>
<div class="department">
    <a href="department_inventory.php?id=<?= $dep['id'] ?>">
    <?php if(!empty($dep['image'])): ?>
        <img src="../uploads/<?= htmlspecialchars($dep['image']) ?>" alt="<?= htmlspecialchars($dep['name']) ?>">
    <?php else: ?>
        <img src="../uploads/default.png" alt="No image">
    <?php endif; ?>
        <?= htmlspecialchars($dep['name']) ?>
    </a>
</div>
<?php endwhile; ?>
</div>

</div>
</body>
</html>
