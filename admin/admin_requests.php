<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

// Батлах / татгалзах үйлдэл
if(isset($_GET['approve'])){
    $id = (int)$_GET['approve'];
    $conn->query("UPDATE inventory SET request_status='approved', status='Актлагдсан' WHERE id=$id");
}
if(isset($_GET['reject'])){
    $id = (int)$_GET['reject'];
    $conn->query("UPDATE inventory SET request_status='rejected' WHERE id=$id");
}

// Хүсэлтүүд
$requests = $conn->query("SELECT i.*, u.name as engineer_name FROM inventory i LEFT JOIN users u ON i.engineer_id=u.id WHERE i.request_status='pending'");
?>
<h2>Актлах хүсэлтүүд</h2>
<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Нэр</th>
<th>Инженер</th>
<th>Статус</th>
<th>Үйлдэл</th>
</tr>
<?php while($row = $requests->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['engineer_name']) ?></td>
<td><?= $row['status'] ?></td>
<td>
    <a href="?approve=<?= $row['id'] ?>">Батлах</a> |
    <a href="?reject=<?= $row['id'] ?>">Татгалзах</a>
</td>
</tr>
<?php endwhile; ?>
</table>
