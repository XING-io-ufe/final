<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

require '../db.php';

$result = $conn->query("SELECT * FROM users ORDER BY role, name");
?>

<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title>Хэрэглэгчид удирдах</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI', Arial;
    background:#f3f6fc;
    display:flex;
}

/* ========== SIDEBAR ========== */
.sidebar{
    width:250px;
    min-height:100vh;
    background:linear-gradient(180deg,#1e3c72,#2a5298);
    color:white;
    padding-top:25px;
    position:fixed;
    left:0;
}

.sidebar-header{
    text-align:center;
    margin-bottom:20px;
}

.sidebar-logo{
    width:90px;
    border-radius:50%;
    border:3px solid rgba(255,255,255,0.3);
    margin-bottom:10px;
}

.sidebar a{
    text-decoration:none;
    padding:12px 20px;
    margin:8px 15px;
    display:block;
    color:white;
    border-radius:10px;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.15);
    transform:translateX(6px);
}

/* ========== MAIN CONTENT ========== */
.main-content{
    margin-left:250px;
    padding:40px;
}

h1{
    font-size:28px;
    color:#1e3c72;
    margin-bottom:20px;
}

/* ADD USER BUTTON */
.add-user{
    background:#1e3c72;
    padding:12px 18px;
    text-decoration:none;
    color:white;
    border-radius:10px;
    font-weight:600;
    transition:0.3s;
}

.add-user:hover{
    background:#2a5298;
    transform:scale(1.03);
}

/* ========== TABLE CARD ========== */
.table-card{
    margin-top:25px;
    background:white;
    border-radius:15px;
    padding:20px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

table{
    width:100%;
    border-collapse:collapse;
    font-size:15px;
}

th{
    background:#f1f5f9;
    padding:14px;
    text-align:left;
    color:#475569;
    border-bottom:2px solid #e2e8f0;
    font-weight:600;
}

td{
    padding:12px;
    border-bottom:1px solid #e2e8f0;
}

/* Role badges */
.role-badge{
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
    display:inline-block;
}

.role-admin{ background:#ffe0e0; color:#b91c1c; }
.role-engineer{ background:#e0ffe5; color:#166534; }
.role-teacher{ background:#e6f0ff; color:#1d4ed8; }
.role-user{ background:#f3f4f6; color:#374151; }

/* Action links */
.action-link{
    color:#1e3c72;
    font-weight:600;
    text-decoration:none;
    margin-right:10px;
}

.action-link:hover{
    color:#2a5298;
    text-decoration:underline;
}
</style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header">
        <img src="../uploads/logo.png" class="sidebar-logo">
        <h2>Админ</h2>
    </div>

    <a href="dashboard.php">Dashboard</a>
    <a href="users.php">Хэрэглэгчид</a>
    <a href="departments.php">Салбар/Сургууль</a>
    <a href="inventory.php">Эд хөрөнгө</a>
    <a href="request_inventory.php">Актлах хүсэлтүүд</a>
    <a href="../reports/report.php">Тайлан</a>
    <a href="../logout.php">Гарах</a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <h1>Хэрэглэгчид удирдах</h1>

    <a href="add_user.php" class="add-user">+ Шинэ хэрэглэгч нэмэх</a>

    <div class="table-card">
        <table>
            <tr>
                <th>ID</th>
                <th>Нэр</th>
                <th>И-мэйл</th>
                <th>Роль</th>
                <th>Үйлдэл</th>
            </tr>

            <?php while($row = $result->fetch_assoc()): ?>

                <?php
                    $roleClass = "role-user";
                    switch($row['role']){
                        case 'admin': $roleClass = 'role-admin'; break;
                        case 'engineer': $roleClass = 'role-engineer'; break;
                        case 'teacher': $roleClass = 'role-teacher'; break;
                    }
                ?>

                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>

                    <td>
                        <span class="role-badge <?= $roleClass ?>">
                            <?= ucfirst($row['role']) ?>
                        </span>
                    </td>

                    <td>
                        <a class="action-link" href="edit_user.php?id=<?= $row['id'] ?>">Засах</a>
                        |
                        <a class="action-link" 
                           href="delete_user.php?id=<?= $row['id'] ?>" 
                           onclick="return confirm('Устгах уу?')">Устгах</a>
                    </td>
                </tr>

            <?php endwhile; ?>

        </table>
    </div>

</div>

</body>
</html>
