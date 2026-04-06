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
body{
    margin:0;
    font-family:'Segoe UI', Arial;
    display:flex;
    min-height:100vh;
    background:#f3f6fc;
}

/* ================= SIDEBAR ================= */
.sidebar{
    width:250px;
    background:linear-gradient(180deg,#1e3c72,#2a5298);
    color:white;
    min-height:100vh;
    padding-top:25px;
    position:fixed;
}
.sidebar-header{
    text-align:center;
    margin-bottom:20px;
}
.sidebar-logo{
    width:90px;
    border-radius:50%;
    border:3px solid rgba(255,255,255,0.3);
    margin-bottom:10px;
}
.sidebar a{
    display:block;
    text-decoration:none;
    color:white;
    margin:8px 15px;
    padding:12px 18px;
    border-radius:10px;
    transition:0.25s;
}
.sidebar a:hover{
    background:rgba(255,255,255,0.15);
    transform:translateX(6px);
}

/* ================= MAIN ================= */
.main-content{
    margin-left:250px;
    padding:40px;
}
h1{
    color:#1e3c72;
    margin-bottom:20px;
}
.add-inventory{
    display:inline-block;
    padding:10px 15px;
    background:#1e3c72;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-weight:600;
    transition:0.3s;
    margin-bottom:20px;
}
.add-inventory:hover{
    background:#2a5298;
    transform:translateY(-2px);
}

/* Departments grid */
.department-list{
    display:flex;
    flex-wrap:wrap;
    gap:25px;
}
.department{
    width:180px;
    text-align:center;
    background:white;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    transition:0.3s;
    padding:15px;
}
.department:hover{
    transform:translateY(-5px);
    box-shadow:0 12px 25px rgba(0,0,0,0.12);
}
.department img{
    width:150px;
    height:150px;
    object-fit:cover;
    border-radius:10px;
    border:2px solid #ccc;
    transition:0.3s;
}
.department img:hover{
    transform:scale(1.05);
    border-color:#1e3c72;
}
.department a{
    text-decoration:none;
    color:#1e3c72;
    font-weight:600;
    display:block;
    margin-top:10px;
    transition:0.3s;
}
.department a:hover{
    color:#2a5298;
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header">
        <img src="../uploads/logo.png" class="sidebar-logo">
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

<!-- MAIN -->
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
