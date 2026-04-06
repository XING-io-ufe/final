<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'engineer'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM inventory WHERE engineer_id=$user_id");
?>
<h2>Миний хариуцсан эд хөрөнгө</h2>
<table border="1">
<tr>
<th>ID</th>
<th>Нэр</th>
<th>Ангилал</th>
<th>Байршил</th>
<th>Статус</th>
<th>Үйлдэл</th>
</tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['category'] ?></td>
<td><?= $row['location'] ?></td>
<td><?= $row['status'] ?></td>
<td>
<a href="edit_inventory.php?id=<?= $row['id'] ?>">Засах</a>
</td>
</tr>
<?php } ?>
</table>
