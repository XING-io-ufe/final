<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

$result = $conn->query("SELECT inventory.*, users.name as engineer_name FROM inventory LEFT JOIN users ON inventory.engineer_id = users.id");
?>
<h2>Бүх эд хөрөнгө</h2>
<table border="1">
<tr>
<th>ID</th>
<th>Нэр</th>
<th>Ангилал</th>
<th>Байршил</th>
<th>Хариуцсан инженер</th>
<th>Статус</th>
</tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['category'] ?></td>
<td><?= $row['location'] ?></td>
<td><?= $row['engineer_name'] ?></td>
<td><?= $row['status'] ?></td>
</tr>
<?php } ?>
</table>
