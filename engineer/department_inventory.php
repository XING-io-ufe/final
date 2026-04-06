<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'engineer'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

if(!isset($_GET['id'])) die("Салбарын ID заавал шаардлагатай.");

$user_id = $_SESSION['user_id'];
$dep_id = (int)$_GET['id'];

// Салбарын мэдээлэл
$department = $conn->query("SELECT * FROM departments WHERE id=$dep_id")->fetch_assoc();
if(!$department) die("Тухайн салбар олдсонгүй.");

// Тухайн салбарын эд хөрөнгө (зөвхөн инженерийн хариуцсан)
$inventory = $conn->query("
    SELECT i.*, u.name as engineer_name
    FROM inventory i
    LEFT JOIN users u ON i.engineer_id = u.id
    WHERE i.department_id=$dep_id AND i.engineer_id=$user_id
");
?>
<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($department['name']) ?> - Миний эд хөрөнгө</title>
<style>
body{font-family:Arial,sans-serif;margin:0;display:flex;min-height:100vh;background:#f0f2f5;}
.sidebar{width:220px;background:#004080;color:white;display:flex;flex-direction:column;padding-top:20px;}
.sidebar h2{text-align:center;margin-bottom:20px;font-size:18px;}
.sidebar a{text-decoration:none;color:white;padding:12px 20px;margin:5px 10px;border-radius:5px;transition:background-color .3s;}
.sidebar a:hover{background:#0066cc;}
.main-content{flex:1;padding:30px;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
table, th, td{border:1px solid #ccc;}
th, td{padding:10px;text-align:left;}
th{background:#004080;color:white;}
a.action-link{text-decoration:none;color:#004080;margin-right:10px;font-weight:bold;}
a.action-link:hover{color:#0066cc;}
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
<h1><?= htmlspecialchars($department['name']) ?> - Миний эд хөрөнгө</h1>
<a href="inventory.php">← Буцах</a>

<?php if($inventory->num_rows>0): ?>
<table>
<tr>
<th>ID</th>
<th>Нэр</th>
<th>Ангилал</th>
<th>Байршил</th>
<th>Хариуцсан инженер</th>
<th>Статус</th>
<th>Үйлдэл</th>
</tr>
<?php while($row = $inventory->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['category']) ?></td>
<td><?= htmlspecialchars($row['location']) ?></td>
<td><?= htmlspecialchars($row['engineer_name']) ?></td>
<td><?= htmlspecialchars($row['status']) ?></td>
<td>
<a class="action-link" href="edit_inventory.php?id=<?= $row['id'] ?>">Засах</a>
</td>
</tr>
<?php endwhile; ?>
</table>
<?php else: ?>
<p>Энэ салбарт таны хариуцсан эд хөрөнгө байхгүй байна.</p>
<?php endif; ?>
</div>
</body>
</html>
