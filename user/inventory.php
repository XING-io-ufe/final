<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

$user_id = $_SESSION['user_id'];

// Хэрэглэгчийн эзэмшдэг эд хөрөнгийг авах
$stmt = $conn->prepare("
    SELECT i.id, i.name, i.category, i.status, d.name AS department_name
    FROM inventory i
    LEFT JOIN departments d ON i.department_id = d.id
    WHERE i.owner_id = ?
    ORDER BY i.id DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$inventory = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title>Миний эд хөрөнгө</title>
<style>
body {
    font-family: Arial, sans-serif;
    margin:0;
    display:flex;
    min-height:100vh;
    background:#f0f2f5;
}
/* Sidebar */
.sidebar {
    width:220px;
    background:#004080;
    color:white;
    display:flex;
    flex-direction:column;
    padding-top:20px;
}
.sidebar h2{
    text-align:center;
    margin-bottom:20px;
    font-size:20px;
}
.sidebar a{
    text-decoration:none;
    color:white;
    padding:12px 20px;
    margin:5px 10px;
    border-radius:5px;
    transition:background 0.3s;
}
.sidebar a:hover{ background:#0066cc; }

/* Main content */
.main-content{
    flex:1;
    padding:30px;
}
h1{
    color:#004080;
    margin-bottom:20px;
}

/* Table styling */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
    border-radius:8px;
    overflow:hidden;
}
th, td{
    padding:12px;
    text-align:left;
    border-bottom:1px solid #ccc;
}
th{
    background:#004080;
    color:white;
}
tr:hover{
    background:#f1f7ff;
}
p{
    font-size:16px;
    color:#555;
    background:white;
    padding:15px;
    border-radius:8px;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
}
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
<h1>Миний эд хөрөнгө</h1>

<?php if($inventory->num_rows > 0): ?>
<table>
<tr>
<th>ID</th>
<th>Нэр</th>
<th>Ангилал</th>
<th>Салбар/Сургууль</th>
<th>Статус</th>
</tr>
<?php while($row = $inventory->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['category']) ?></td>
<td><?= htmlspecialchars($row['department_name']) ?></td>
<td><?= htmlspecialchars($row['status']) ?></td>
</tr>
<?php endwhile; ?>
</table>
<?php else: ?>
<p>Танд эд хөрөнгө алга байна.</p>
<?php endif; ?>

</div>
</body>
</html>
