<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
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

// Батлагдсан эд хөрөнгийг автоматаар устгах
$conn->query("DELETE FROM inventory WHERE department_id=$dep_id AND request_status='approved'");

// Салбарын бүх эд хөрөнгийг engineer, эзэмшигч, request_status-г хамт авна
$inventory = $conn->query("
    SELECT inventory.*, 
           users.name AS engineer_name, 
           owners.name AS owner_name
    FROM inventory
    LEFT JOIN users ON inventory.engineer_id = users.id
    LEFT JOIN users AS owners ON inventory.owner_id = owners.id
    WHERE inventory.department_id = $dep_id
    ORDER BY inventory.id DESC
");

// Нийт ширхэг (quantity) авах
$totalResult = $conn->query("
    SELECT COALESCE(SUM(quantity),0) AS total_quantity 
    FROM inventory 
    WHERE department_id = $dep_id
");
$totalData = $totalResult->fetch_assoc();
$total_quantity = $totalData['total_quantity'];
?>
<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($department['name']) ?> - Эд хөрөнгө</title>
<style>
/* ========== BODY ========== */
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    margin: 0;
    display: flex;
    min-height: 100vh;
    background: #f5f7fa;
}

/* ========== SIDEBAR ========== */
.sidebar {
    width: 240px;
    background: linear-gradient(180deg,#1e3c72,#2a5298);
    color: white;
    display: flex;
    flex-direction: column;
    padding-top: 20px;
}
.sidebar-header { text-align: center; margin-bottom: 20px; }
.sidebar-logo { width: 90px; height:auto; border-radius: 10px; border: 2px solid #fff; margin-bottom: 10px; }
.sidebar a {
    color: white;
    text-decoration: none;
    padding: 12px 20px;
    margin: 5px 10px;
    border-radius: 8px;
    transition: 0.3s;
    font-weight: 500;
}
.sidebar a:hover { background: rgba(255,255,255,0.15); transform: translateX(5px); }

/* ========== MAIN CONTENT ========== */
.main-content {
    flex: 1;
    padding: 30px 40px;
}
h1 {
    color: #1e3c72;
    margin-bottom: 5px;
}
p.total-quantity {
    font-size: 16px;
    font-weight: 600;
    color: #2a5298;
    margin-bottom: 15px;
}

/* ========== TABLE ========== */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    border-radius: 8px;
    overflow: hidden;
}
th, td {
    padding: 12px 15px;
    text-align: left;
}
th {
    background: #1e3c72;
    color: white;
    font-weight: 600;
}
tr:nth-child(even) { background: #f8f9fa; }
tr:hover { background: #e3eaf7; }
td a.action-link {
    text-decoration: none;
    font-weight: 500;
    margin-right: 10px;
    color: #1e3c72;
    transition: 0.2s;
}
td a.action-link:hover { color: #2a5298; }

/* ========== RESPONSIVE ========== */
@media(max-width: 1024px) {
    .sidebar { width: 200px; }
    .main-content { padding: 20px; }
}
@media(max-width: 768px) {
    body { flex-direction: column; }
    .sidebar { width: 100%; min-height: auto; padding-bottom: 10px; }
    .main-content { padding: 15px; }
    table, th, td { font-size: 14px; }
}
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
<h1><?= htmlspecialchars($department['name']) ?> - Эд хөрөнгө</h1>
<p class="total-quantity">Нийт эд зүйлсийн ширхэг: <?= $total_quantity ?></p>
<a href="inventory.php">← Буцах</a>

<?php if($inventory->num_rows>0): ?>
<table>
<tr>
<th>ID</th>
<th>Нэр</th>
<th>Ширхэг</th>
<th>Ангилал</th>
<th>Байршил</th>
<th>Хариуцсан инженер</th>
<th>Эзэмшигч багш</th>
<th>Статус</th>
<th>Хүсэлтийн төлөв</th>
<th>Үйлдэл</th>
</tr>
<?php while($row = $inventory->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= $row['quantity'] ?></td>
<td><?= htmlspecialchars($row['category']) ?></td>
<td><?= htmlspecialchars($row['location']) ?></td>
<td><?= htmlspecialchars($row['engineer_name'] ?? '—') ?></td>
<td><?= htmlspecialchars($row['owner_name'] ?? '—') ?></td>
<td><?= htmlspecialchars($row['status']) ?></td>
<td>
<?php
switch($row['request_status']){
    case 'none': echo "Хүсэлт илгээгээгүй"; break;
    case 'pending': echo "Хүлээгдэж байна"; break;
    case 'approved': echo "Батлагдсан"; break;
    case 'rejected': echo "Татгалзсан"; break;
    default: echo htmlspecialchars($row['request_status']);
}
?>
</td>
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
