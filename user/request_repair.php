<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

// Хүсэлт хадгалах
if(isset($_POST['submit'])){
    $user_id = $_SESSION['user_id'];
    $department_id = $_POST['department_id'];
    $room_no = $_POST['room_no'];
    $requester_name = $_POST['requester_name'];
    $phone = $_POST['phone'];
    $issue = $_POST['issue'];
    $status = "ШИНЭ";

    $stmt = $conn->prepare("INSERT INTO repair_requests 
        (user_id, department_id, room_no, requester_name, phone, issue, status, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("iisssss", $user_id, $department_id, $room_no, $requester_name, $phone, $issue, $status);

    if($stmt->execute()){
        $success = "✅ Засварын хүсэлт амжилттай илгээгдлээ!";
    } else {
        $error = "❌ Алдаа гарлаа!";
    }
    $stmt->close();
}

// Салбар / сургууль авах
$departments = $conn->query("SELECT id, name FROM departments");

// Өмнөх дуудлагуудыг авах
$user_id = $_SESSION['user_id'];
$requests = $conn->query("
    SELECT r.id, d.name as department_name, r.room_no, r.requester_name, r.phone, r.issue, r.status, IFNULL(r.comment,'') as comment, r.created_at 
    FROM repair_requests r
    JOIN departments d ON r.department_id=d.id
    WHERE r.user_id = $user_id
    ORDER BY r.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title>Засварын дуудлага өгөх</title>
<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: url('../images/bg.jpg') no-repeat center center fixed;
    background-size: cover;
    display: flex;
}
/* Sidebar */
.sidebar {
    width: 220px;
    background: #004080;
    color: white;
    display: flex;
    flex-direction: column;
    padding-top: 20px;
    min-height: 100vh;
}
.sidebar-header { text-align: center; margin-bottom: 20px; }
.sidebar-logo { width: 100px; height: auto; margin-bottom: 10px; border-radius: 8px; border: 2px solid #fff; }
.sidebar h2 { text-align: center; margin-bottom: 20px; font-size: 20px; }
.sidebar a { text-decoration: none; color: white; padding: 12px 20px; margin: 5px 10px; border-radius: 5px; transition: background 0.3s; }
.sidebar a:hover { background: #0066cc; }

/* Main content */
.main {
    flex: 1;
    display: flex;
    gap: 30px; 
    margin-left: 220px;
    margin-top: 40px;
    padding-right: 20px;
    flex-wrap: wrap;
}
.form-container {
    background: rgba(255, 255, 255, 0.95);
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    width: 450px;
    min-width: 300px;
}
.form-container h2 { text-align: center; color: #004080; margin-bottom: 25px; }
label { font-weight: bold; display: block; margin-top: 10px; margin-bottom: 5px; color: #333; }
input, select, textarea, button { width: 100%; padding: 12px; margin-bottom: 15px; border-radius: 8px; border: 1px solid #ccc; font-size: 14px; }
textarea { height: 100px; resize: none; }
button { background: #004080; color: white; border: none; font-weight: bold; cursor: pointer; transition: 0.3s; }
button:hover { background: #0066cc; }
.msg { text-align: center; margin: 10px 0; font-weight: bold; }
.success { color: green; }
.error { color: red; }

/* Requests table */
.requests-table {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    flex: 1;
    min-width: 400px;
    overflow-x: auto;
    padding: 20px;
}
.requests-table h2 { color: #004080; margin-bottom: 15px; }
.requests-table table { width: 100%; border-collapse: collapse; }
.requests-table th, .requests-table td { padding: 10px; border: 1px solid #ddd; text-align: left; }
.requests-table th { background: #004080; color: white; }
.requests-table tr:nth-child(even) { background: #f9f9f9; }

/* Responsive */
@media(max-width: 900px){
    .main { flex-direction: column; margin-left: 0; padding: 20px; }
    .form-container { width: 100%; }
    .requests-table { width: 100%; margin-top: 20px; }
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <img src="../uploads/logo.png" alt="Лого" class="sidebar-logo">
        <h2>Хэрэглэгч</h2>
    </div>
    <a href="dashboard.php">Dashboard</a>
    <a href="inventory.php">Миний эд хөрөнгө</a>

    <a href="request_repair.php">Засварын дуудлага өгөх</a>
    <a href="../logout.php">Гарах</a>
</div>

<div class="main">
    <!-- Form -->
    <div class="form-container">
        <h2>Засварын дуудлага өгөх</h2>
        <?php if(isset($success)) echo "<p class='msg success'>$success</p>"; ?>
        <?php if(isset($error)) echo "<p class='msg error'>$error</p>"; ?>
        <form method="post">
            <label>Сургууль / Салбар</label>
            <select name="department_id" required>
                <option value="">-- Сонгоно уу --</option>
                <?php while($row = $departments->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                <?php endwhile; ?>
            </select>

            <label>Өрөөний тоот</label>
            <input type="text" name="room_no" placeholder="Жишээ: 305" required>

            <label>Дуудлага өгсөн хүний нэр</label>
            <input type="text" name="requester_name" placeholder="Өөрийн нэрээ бичнэ үү" required>

            <label>Утасны дугаар</label>
            <input type="tel" name="phone" placeholder="Жишээ: 88001234" required>

            <label>Асуудлын тайлбар</label>
            <textarea name="issue" placeholder="Асуудлаа дэлгэрэнгүй бичнэ үү..." required></textarea>

            <button type="submit" name="submit">Хүсэлт илгээх</button>
        </form>
    </div>

    <!-- Requests Table -->
    <div class="requests-table">
        <h2>Өмнөх дуудлагууд</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Сургууль</th>
                <th>Өрөө</th>
                <th>Хүсэлт гаргагч</th>
                <th>Утас</th>
                <th>Асуудал</th>
                <th>Статус</th>
                <th>Коммент</th>
                <th>Огноо</th>
            </tr>
            <?php while($row = $requests->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['department_name']) ?></td>
                <td><?= htmlspecialchars($row['room_no']) ?></td>
                <td><?= htmlspecialchars($row['requester_name']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['issue']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= htmlspecialchars($row['comment']) ?></td>
                <td><?= $row['created_at'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

</body>
</html>
