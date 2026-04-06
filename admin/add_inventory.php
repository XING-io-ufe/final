<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

// Fetch data
$engineers = $conn->query("SELECT id, name, email FROM users WHERE role='engineer'")->fetch_all(MYSQLI_ASSOC);
$departments = $conn->query("SELECT id, name FROM departments")->fetch_all(MYSQLI_ASSOC);
$owners = $conn->query("SELECT id, name, email, role FROM users WHERE role IN ('user','teacher')")->fetch_all(MYSQLI_ASSOC);

// Add Inventory
if(isset($_POST['add'])){
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $quantity = (int)$_POST['quantity'];
    $location = trim($_POST['location']);
    $engineer_id = $_POST['engineer_id'] ?: null;
    $department_id = $_POST['department_id'] ?: null;
    $owner_id = $_POST['owner_id'] ?: null;
    $status = trim($_POST['status']);
    $errors = [];

    if($name === '') $errors[] = "Хариуцагчийн нэр оруулна уу.";
    if($category === '') $errors[] = "Ангилал сонгоно уу.";
    if($quantity <= 0) $errors[] = "Тоо ширхэг 1-ээс их байх ёстой.";
    if(!$department_id) $errors[] = "Салбар/Сургууль сонгоно уу.";

    if(empty($errors)){
        $stmt = $conn->prepare("INSERT INTO inventory (name, category, quantity, location, engineer_id, status, department_id, owner_id, created_at)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");

        $stmt->bind_param("ssisissi", $name, $category, $quantity, $location, $engineer_id, $status, $department_id, $owner_id);
        if($stmt->execute()){
            header("Location: inventory.php");
            exit;
        } else {
            $errors[] = $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title>Шинэ эд хөрөнгө нэмэх</title>

<style>
body{
    margin:0;
    font-family: 'Segoe UI', Arial;
    display:flex;
    background:#f3f6fc;
}

/* Sidebar */
.sidebar{
    width:250px;
    min-height:100vh;
    background:#1e3c72;
    background:linear-gradient(180deg,#1e3c72,#2a5298);
    color:white;
    padding-top:25px;
    position:fixed;
    left:0;
    top:0;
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
    display:flex;
    align-items:center;
    gap:12px;
    padding:12px 20px;
    margin:6px 15px;
    color:white;
    text-decoration:none;
    border-radius:10px;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.15);
    transform:translateX(6px);
}

.sidebar a.active{
    background:rgba(255,255,255,0.25);
}

/* Main */
.main-content{
    margin-left:250px;
    padding:40px;
    width:100%;
}

/* Card */
.form-card{
    background:white;
    padding:30px;
    max-width:840px;
    margin:auto;
    border-radius:20px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    animation:fadeIn 0.3s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(10px);}
    to{opacity:1; transform:translateY(0);}
}

h1{
    color:#1e3c72;
    margin-bottom:20px;
    font-size:28px;
}

/* Form */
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
    outline:none;
    transition:0.2s;
    font-size:15px;
    background:#f8fafc;
}

input:focus, select:focus{
    border-color:#2563eb;
    background:white;
    box-shadow:0 0 0 3px rgba(37,99,235,0.15);
}

.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.full{
    grid-column:1 / -1;
}

/* Button */
button{
    width:100%;
    padding:14px;
    background:#1e3c72;
    border:none;
    color:white;
    border-radius:12px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#2a5298;
    transform:scale(1.02);
}

/* Errors */
.errors{
    background:#fee2e2;
    color:#b91c1c;
    padding:12px;
    border-radius:10px;
    margin-bottom:15px;
    border:1px solid #fecaca;
}

@media(max-width:800px){
    .grid{grid-template-columns:1fr;}
    .main-content{padding:20px;}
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

    <h1>🆕 Шинэ эд хөрөнгө нэмэх</h1>

    <div class="form-card">

        <?php if(!empty($errors)): ?>
            <div class="errors">
                <?php foreach($errors as $e) echo "<div>• ".htmlspecialchars($e)."</div>"; ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="grid">

                <div>
                    <div class="label">Хариуцагчийн нэр</div>
                    <input type="text" name="name" required>
                </div>

                <div>
                    <div class="label">Ангилал</div>
                    <select name="category" required>
                        <option value="">-- Сонгоно уу --</option>
                        <option>Компьютер</option>
                        <option>Проектор</option>
                        <option>Ухаалаг дэлгэц</option>
                        <option>WiFi төхөөрөмж</option>
                        <option>Сүлжээний төхөөрөмж</option>
                        <option>Ширээ</option>
                        <option>Сандал</option>
                        <option>Тавиур</option>
                        <option>Шаф</option>
                        <option>Оффисын тавилга</option>
                        <option>Гал тогооны тавилга</option>
                        <option>Хураамж</option>
                    </select>
                </div>

                <div>
                    <div class="label">Тоо ширхэг</div>
                    <input type="number" name="quantity" min="1" value="1" required>
                </div>

                <div>
                    <div class="label">Байршил</div>
                    <input type="text" name="location">
                </div>

                <div>
                    <div class="label">Салбар / Сургууль</div>
                    <select name="department_id" required>
                        <option value="">-- Сонгоно уу --</option>
                        <?php foreach($departments as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <div class="label">Хариуцсан инженер</div>
                    <select name="engineer_id">
                        <option value="">-- Сонгоно уу --</option>
                        <?php foreach($engineers as $e): ?>
                            <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <div class="label">Эзэмшигч багш</div>
                    <select name="owner_id">
                        <option value="">-- Сонгоно уу --</option>
                        <?php foreach($owners as $o): ?>
                            <option value="<?= $o['id'] ?>">
                                <?= htmlspecialchars($o['name']) ?> (<?= $o['role'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <div class="label">Статус</div>
                    <select name="status">
                        <option>Идэвхтэй</option>
                        <option>Эвдэрсэн</option>
                        <option>Засварт орсон</option>
                    </select>
                </div>

                <div class="full">
                    <button name="add">➕ Нэмэх</button>
                </div>

            </div>
        </form>

    </div>
</div>

</body>
</html>