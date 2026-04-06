<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

if(!isset($_GET['id'])){
    header("Location: users.php");
    exit;
}

$user_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    echo "Хэрэглэгч олдсонгүй!";
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = $_POST['password'];

    if(!empty($password)){
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, role=?, password=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $email, $role, $password_hashed, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, role=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $role, $user_id);
    }

    if($stmt->execute()){
        $success = "Хэрэглэгчийн мэдээлэл амжилттай шинэчлэгдлээ!";
        $stmt->close();
        $stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
    } else {
        $error = "Алдаа гарлаа: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title>Хэрэглэгч засах</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI', Arial;
    background:#f3f6fc;
    display:flex;
}

/* SIDEBAR */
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
    margin-bottom:10px;
    border:3px solid rgba(255,255,255,0.3);
}

.sidebar a{
    text-decoration:none;
    padding:12px 20px;
    margin:8px 15px;
    display:flex;
    color:white;
    border-radius:10px;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.15);
    transform:translateX(6px);
}

/* MAIN */
.main-content{
    margin-left:250px;
    padding:40px;
    width:100%;
}

h1{
    color:#1e3c72;
    font-size:28px;
    margin-bottom:25px;
}

/* CARD FORM */
.form-card{
    background:white;
    padding:30px;
    border-radius:18px;
    max-width:600px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    animation:fadeIn 0.3s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(10px);}
    to{opacity:1; transform:translateY(0);}
}

.label{
    font-weight:600;
    margin-bottom:6px;
    color:#334155;
}

input,select{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #cbd5e1;
    margin-bottom:15px;
    background:#f8fafc;
    transition:0.2s;
    font-size:15px;
}

input:focus, select:focus{
    border-color:#2563eb;
    background:white;
    box-shadow:0 0 0 3px rgba(37,99,235,0.15);
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    background:#1e3c72;
    border:none;
    border-radius:12px;
    color:white;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#2a5298;
    transform:scale(1.02);
}

/* MESSAGES */
.success{
    background:#dcfce7;
    color:#166534;
    padding:15px;
    border-left:5px solid #22c55e;
    margin-bottom:15px;
    border-radius:10px;
}

.error{
    background:#fee2e2;
    color:#b91c1c;
    padding:15px;
    border-left:5px solid #ef4444;
    margin-bottom:15px;
    border-radius:10px;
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
    <a href="report.php">Тайлан</a>
    <a href="../logout.php">Гарах</a>
</div>

<!-- MAIN -->
<div class="main-content">

    <h1>👤 Хэрэглэгч засварлах</h1>

    <div class="form-card">

        <?php if(isset($success)): ?>
            <div class="success"><?= $success ?></div>
        <?php endif; ?>

        <?php if(isset($error)): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">

            <div class="label">Нэр</div>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

            <div class="label">Имэйл</div>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

            <div class="label">Шинэ нууц үг (заавал биш)</div>
            <input type="password" name="password" placeholder="Шинэ нууц үг оруулах">

            <div class="label">Үүрэг</div>
            <select name="role" required>
                <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Админ</option>
                <option value="user" <?= $user['role']=='user'?'selected':'' ?>>Хэрэглэгч</option>
                <option value="teacher" <?= $user['role']=='teacher'?'selected':'' ?>>Багш</option>
                <option value="engineer" <?= $user['role']=='engineer'?'selected':'' ?>>Инженер</option>
            </select>

            <button type="submit" name="update">💾 Шинэчлэх</button>

        </form>
    </div>
</div>

</body>
</html>
