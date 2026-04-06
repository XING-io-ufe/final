<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

if(!isset($_GET['id'])){
    die("Салбар ID заавал шаардлагатай.");
}

$dep_id = (int)$_GET['id'];
$department = $conn->query("SELECT * FROM departments WHERE id=$dep_id")->fetch_assoc();
if(!$department) die("Тухайн салбар олдсонгүй.");

// Эд хөрөнгийг салбар, инженер, эзэмшигчтэй нийлүүлэн авах
$inventory = $conn->query("
    SELECT inventory.*, 
           users.name AS engineer_name, 
           owners.name AS owner_name
    FROM inventory
    LEFT JOIN users ON inventory.engineer_id = users.id
    LEFT JOIN users AS owners ON inventory.owner_id = owners.id
    WHERE inventory.department_id = $dep_id
");
?>
<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($department['name']) ?> - Эд хөрөнгө</title>
<style>
body { font-family: Arial,sans-serif; margin:0; display:flex; min-height:100vh; background:#f0f2f5; }
.sidebar { width:220px; background:#004080; color:white; display:flex; flex-direction:column; padding-top:20px; }
.sidebar h2{text-align:center;margin-bottom:20px;font-size:18px;}
.sidebar a{text-decoration:none;color:white;padding:12px 20px;margin:5px 10px;border-radius:5px;transition:background-color .3s;}
.sidebar a:hover{background:#0066cc;}
.main-content{flex:1;padding:30px;}
h1{color:#004080;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
table,th,td{border:1px solid #ccc;}
th,td{padding:10px;text-align:left;}
a.action-link{text-decoration:none;color:#004080;margin-right:10px;font-weight:bold;}
a.action-link:hover{color:#0066cc;}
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
<h1><?= htmlspecialchars($department['name']) ?> - Эд хөрөнгө</h1>
<a href="inventory.php">← Буцах</a>

<?php if($inventory->num_rows>0): ?>
<table>
<tr>
<th>ID</th>
<th>Нэр</th>
<th>Ангилал</th>
<th>Байршил</th>
<th>Хариуцсан инженер</th>
<th>Эзэмшигч багш</th>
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
<td><?= htmlspecialchars($row['owner_name']) ?></td>
<td><?= htmlspecialchars($row['status']) ?></td>
<td>
<a class="action-link" href="edit_inventory.php?id=<?= $row['id'] ?>">Засах</a>
<a class="action-link" href="delete_inventory.php?id=<?= $row['id'] ?>" onclick="return confirm('Устгах уу?')">Устгах</a>
</td>
</tr>
<?php endwhile; ?>
</table>
<?php else: ?>
<p>Энэ салбарт эд хөрөнгө байхгүй байна.</p>
<?php endif; ?>
</div>
</body>
</html>
