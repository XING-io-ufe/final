<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

/* ===== Action ===== */
if(isset($_POST['action'], $_POST['id'])){
    $id=(int)$_POST['id'];
    if($_POST['action']=='approved'){
        $conn->query("UPDATE inventory SET request_status='approved', engineer_id=NULL WHERE id=$id");
    }else{
        $conn->query("UPDATE inventory SET request_status='rejected' WHERE id=$id");
    }
}

/* ===== Stats ===== */
$pending_count = $conn->query("SELECT COUNT(*) c FROM inventory WHERE request_status='pending'")->fetch_assoc()['c'];
$approved_count = $conn->query("SELECT COUNT(*) c FROM inventory WHERE request_status='approved'")->fetch_assoc()['c'];

/* ===== Lists ===== */
$requests = $conn->query("
SELECT i.*,u.name engineer,d.name department
FROM inventory i
LEFT JOIN users u ON i.engineer_id=u.id
LEFT JOIN departments d ON i.department_id=d.id
WHERE i.request_status='pending'
ORDER BY i.id DESC LIMIT 10
");

$approved = $conn->query("
SELECT i.*,d.name department
FROM inventory i
LEFT JOIN departments d ON i.department_id=d.id
WHERE i.request_status='approved'
ORDER BY i.id DESC LIMIT 10
");
?>

<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title>Актлах хүсэлтүүд</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',Arial;
    background:#f3f6fc;
    display:flex;
}

/* ===== SIDEBAR ===== */
.sidebar{
    width:250px;
    background:linear-gradient(180deg,#1e3c72,#2a5298);
    color:white;
    min-height:100vh;
    position:fixed;
}
.sidebar-header{text-align:center;padding:25px;}
.sidebar-logo{
    width:90px;border-radius:50%;
    border:3px solid rgba(255,255,255,.3);
}
.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    margin:8px 15px;
    padding:12px 18px;
    border-radius:10px;
    transition:.3s;
}
.sidebar a:hover{background:rgba(255,255,255,.15);transform:translateX(6px);}
.sidebar a.active{background:rgba(255,255,255,.25);}

/* ===== MAIN ===== */
.main{
    margin-left:250px;
    padding:40px;
    width:100%;
}
h1,h2{color:#1e3c72;margin-bottom:20px}

/* ===== CARDS ===== */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}
.card{
    background:white;
    padding:25px;
    border-radius:14px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}
.card h3{margin:0;color:#555}
.card .num{font-size:30px;font-weight:700;color:#1e3c72;margin-top:8px}

/* ===== TABLE BOX ===== */
.box{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    margin-bottom:30px;
}
table{width:100%;border-collapse:collapse}
th,td{padding:12px;border-bottom:1px solid #ddd;text-align:left}
th{background:#1e3c72;color:white;font-size:13px;text-transform:uppercase}
tr:nth-child(even){background:#f9f9f9}
tr:hover{background:#f1f1f1}

/* ===== BUTTONS ===== */
button{
    padding:6px 12px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:13px;
}
.approve{background:#28a745;color:white}
.reject{background:#dc3545;color:white}
.approve:hover{background:#218838}
.reject:hover{background:#c82333}

a.action{
    text-decoration:none;
    color:#1e3c72;
    font-weight:600;
    margin-right:10px;
}
a.action:hover{color:#2a5298}
</style>
</head>

<body>

<div class="sidebar">
    <div class="sidebar-header">
        <img src="../uploads/logo.png" class="sidebar-logo">
        <h2>Админ</h2>
    </div>
    <a href="dashboard.php">Dashboard</a>
    <a href="users.php">Хэрэглэгчид</a>
    <a href="departments.php">Салбар</a>
    <a href="inventory.php">Эд хөрөнгө</a>
    <a href="request_inventory.php" class="active">Актлах хүсэлт</a>
    <a href="report.php">Тайлан</a>
    <a href="../logout.php">Гарах</a>
</div>

<div class="main">
<h1>📝 Актлах хүсэлтүүд</h1>

<div class="cards">
    <div class="card">
        <h3>Pending хүсэлт</h3>
        <div class="num"><?= $pending_count ?></div>
    </div>
    <div class="card">
        <h3>Батлагдсан</h3>
        <div class="num"><?= $approved_count ?></div>
    </div>
</div>

<div class="box">
<h2>Сүүлд ирсэн Pending хүсэлтүүд</h2>
<?php if($requests->num_rows): ?>
<table>
<tr>
<th>ID</th><th>Эд хөрөнгө</th><th>Ангилал</th>
<th>Сургууль</th><th>Инженер</th><th>Үйлдэл</th>
</tr>
<?php while($r=$requests->fetch_assoc()): ?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= htmlspecialchars($r['name']) ?></td>
<td><?= htmlspecialchars($r['category']) ?></td>
<td><?= htmlspecialchars($r['department']) ?></td>
<td><?= htmlspecialchars($r['engineer']) ?></td>
<td>
<form method="post" style="display:inline">
<input type="hidden" name="id" value="<?= $r['id'] ?>">
<button name="action" value="approved" class="approve">Батлах</button>
<button name="action" value="rejected" class="reject">Татгалзах</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>
<?php else: ?>
<p>Pending хүсэлт алга.</p>
<?php endif; ?>
</div>

<div class="box">
<h2>Сүүлд батлагдсан эд хөрөнгө</h2>
<?php if($approved->num_rows): ?>
<table>
<tr>
<th>ID</th><th>Эд хөрөнгө</th><th>Ангилал</th><th>Сургууль</th><th>Үйлдэл</th>
</tr>
<?php while($r=$approved->fetch_assoc()): ?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= htmlspecialchars($r['name']) ?></td>
<td><?= htmlspecialchars($r['category']) ?></td>
<td><?= htmlspecialchars($r['department']) ?></td>
<td>
<a class="action" href="edit_inventory.php?id=<?= $r['id'] ?>">Засах</a>
<a class="action" href="delete_inventory.php?id=<?= $r['id'] ?>" onclick="return confirm('Устгах уу?')">Устгах</a>
</td>
</tr>
<?php endwhile; ?>
</table>
<?php else: ?>
<p>Батлагдсан эд хөрөнгө алга.</p>
<?php endif; ?>
</div>

</div>
</body>
</html>
