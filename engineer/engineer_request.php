<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'engineer'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

$user_id = $_SESSION['user_id'];

if(isset($_POST['request_id'])){
    $inv_id = $_POST['request_id'];
    $comment = $_POST['comment'] ?? '';
    $stmt = $conn->prepare("UPDATE inventory SET request_status='pending', request_comment=? WHERE id=? AND engineer_id=?");
    $stmt->bind_param("sii", $comment, $inv_id, $user_id);
    $stmt->execute();
    $msg = "Хүсэлт амжилттай илгээгдлээ.";
}

// Инженерийн эд хөрөнгө, салбарын нэр, эзэмшигч
$inventory = $conn->query("
    SELECT i.*, u.name as owner_name, d.name as department_name
    FROM inventory i
    LEFT JOIN users u ON i.owner_id = u.id
    LEFT JOIN departments d ON i.department_id = d.id
    WHERE i.engineer_id=$user_id
");
?>
<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title>Миний эд хөрөнгө</title>
<style>
body { font-family: Arial,sans-serif; margin:0; display:flex; min-height:100vh; background:#f0f2f5; }
.sidebar { width:220px; background:#004080; color:white; display:flex; flex-direction:column; padding-top:20px; }
.sidebar h2{text-align:center;margin-bottom:20px;font-size:18px;}
.sidebar a{text-decoration:none;color:white;padding:12px 20px;margin:5px 10px;border-radius:5px;transition:background .3s;}
.sidebar a:hover{background:#0066cc;}
.main-content{flex:1;padding:30px;}
h1{color:#004080;}
table{width:100%;border-collapse:collapse;margin-top:20px;background:white;}
table, th, td{border:1px solid #ccc;}
th, td{padding:10px;text-align:left;}
th{background:#004080;color:white;}
button{background:#004080;color:white;border:none;padding:8px 12px;border-radius:5px;cursor:pointer;}
button:hover{background:#0066cc;}
textarea{width:100%;padding:8px;border-radius:5px;border:1px solid #ccc;}
.msg{color:green;margin-bottom:10px;}
.status-pending{color:orange;font-weight:bold;}
.status-approved{color:green;font-weight:bold;}
.status-rejected{color:red;font-weight:bold;}
.status-none{color:gray;}
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
<h1>Миний эд хөрөнгө</h1>
<?php if(isset($msg)) echo "<p class='msg'>$msg</p>"; ?>

<table>
<tr>
<th>ID</th>
<th>Нэр</th>
<th>Ангилал</th>
<th>Байршил</th>
<th>Салбар/Сургууль</th>
<th>Эзэмшигч</th>
<th>Статус</th>
<th>Хүсэлтийн төлөв</th>
<th>Хүсэлт</th>
</tr>
<?php while($row = $inventory->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['category']) ?></td>
<td><?= htmlspecialchars($row['location']) ?></td>
<td><?= htmlspecialchars($row['department_name']) ?></td>
<td><?= htmlspecialchars($row['owner_name']) ?></td>
<td><?= htmlspecialchars($row['status']) ?></td>
<td>
<?php 
$status = $row['request_status'];
switch($status){
    case 'pending': echo "<span class='status-pending'>Хүлээгдэж байна</span>"; break;
    case 'approved': echo "<span class='status-approved'>Батлагдсан</span>"; break;
    case 'rejected': echo "<span class='status-rejected'>Татгалзсан</span>"; break;
    default: echo "<span class='status-none'>Хүсэлт илгээгдээгүй</span>";
}
?>
</td>
<td>
<?php if($status=='none'): ?>
<form method="post">
    <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
    <textarea name="comment" placeholder="Хүсэлтийн тайлбар бичнэ үү..." required></textarea><br>
    <button type="submit">Актлах хүсэлт илгээх</button>
</form>
<?php else: ?>
<p><strong>Тайлбар:</strong> <?= htmlspecialchars($row['request_comment']) ?></p>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</table>

</div>
</body>
</html>
