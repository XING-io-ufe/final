<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

/* -----------------------------
   САЛБАР НЭМЭХ
--------------------------------*/
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $imagePath = '';

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $targetDir = "../uploads/";
        if(!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $fileName = time().'_'.basename($_FILES['image']['name']);
        $targetFile = $targetDir.$fileName;

        if(move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)){
            $imagePath = $fileName;
        }
    }

    $conn->query("INSERT INTO departments (name, image) VALUES ('$name', '$imagePath')");
}

/* -----------------------------
   САЛБАР УСТГАХ
--------------------------------*/
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $dep = $conn->query("SELECT * FROM departments WHERE id=$id")->fetch_assoc();

    if($dep && !empty($dep['image']) && file_exists("../uploads/".$dep['image'])){
        unlink("../uploads/".$dep['image']);
    }
    $conn->query("DELETE FROM departments WHERE id=$id");
}

/* -----------------------------
   САЛБАР ЗАСАХ
--------------------------------*/
if(isset($_POST['update'])){
    $id = intval($_POST['id']);
    $name = $_POST['name'];

    $dep = $conn->query("SELECT * FROM departments WHERE id=$id")->fetch_assoc();
    $imagePath = $dep['image'];

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $targetDir = "../uploads/";
        if(!is_dir($targetDir)) mkdir($targetDir, 0755, true);

        $fileName = time().'_'.basename($_FILES['image']['name']);
        $targetFile = $targetDir.$fileName;

        if(move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)){
            if(!empty($imagePath) && file_exists("../uploads/".$imagePath)){
                unlink("../uploads/".$imagePath);
            }
            $imagePath = $fileName;
        }
    }

    $conn->query("UPDATE departments SET name='$name', image='$imagePath' WHERE id=$id");
}

/* -----------------------------
   БҮХ САЛБАР
--------------------------------*/
$result = $conn->query("SELECT * FROM departments ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title>Салбар/Сургууль удирдах</title>

<style>
body{
    margin:0;
    background:#f3f6fc;
    font-family:'Segoe UI', Arial;
    display:flex;
}

/* ================= SIDEBAR ================= */
.sidebar{
    width:250px;
    background:linear-gradient(180deg,#1e3c72,#2a5298);
    min-height:100vh;
    color:white;
    padding-top:25px;
    position:fixed;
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
    display:block;
    text-decoration:none;
    color:white;
    margin:8px 15px;
    padding:12px 18px;
    border-radius:10px;
    transition:0.25s;
}
.sidebar a:hover{
    background:rgba(255,255,255,0.15);
    transform:translateX(6px);
}

/* ================= MAIN ================= */
.main-content{
    margin-left:250px;
    padding:40px;
}
h1{
    color:#1e3c72;
    margin-bottom:20px;
}

/* Add form */
.add-card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    max-width:420px;
    margin-bottom:25px;
}
.add-card input[type="text"],
.add-card input[type="file"]{
    width:100%;
    padding:10px;
    border-radius:8px;
    margin:8px 0;
    border:1px solid #ccc;
}
.add-card button{
    background:#1e3c72;
    color:white;
    border:none;
    padding:10px 16px;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
    margin-top:6px;
}
.add-card button:hover{
    background:#2a5298;
}

/* Table Card */
.table-card{
    margin-top:20px;
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
}
table{
    width:100%;
    border-collapse:collapse;
}
th{
    padding:14px;
    background:#f1f5f9;
    border-bottom:2px solid #e2e8f0;
    color:#475569;
}
td{
    padding:12px;
    border-bottom:1px solid #e2e8f0;
    font-size:15px;
}

/* Image styling */
.dep-img{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
}

/* Action links */
.action-link{
    text-decoration:none;
    font-weight:600;
    color:#1e3c72;
}
.action-link:hover{
    text-decoration:underline;
}

/* Edit modal/card */
.edit-form{
    background:white;
    margin-top:25px;
    padding:20px;
    border-radius:12px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    max-width:460px;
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

<h1>Салбар / Сургууль удирдах</h1>

<!-- ADD FORM -->
<div class="add-card">
    <h3>Шинэ салбар нэмэх</h3>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Салбарын нэр" required>
        <input type="file" name="image" accept="image/*">
        <button type="submit" name="add">Нэмэх</button>
    </form>
</div>

<!-- LIST -->
<div class="table-card">
    <table>
        <tr>
            <th>ID</th>
            <th>Нэр</th>
            <th>Зураг</th>
            <th>Үйлдэл</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td>
                <?php if(!empty($row['image'])): ?>
                    <img src="../uploads/<?= htmlspecialchars($row['image']) ?>" class="dep-img">
                <?php endif; ?>
            </td>
            <td>
                <a class="action-link" href="departments.php?edit=<?= $row['id'] ?>">Засах</a> |
                <a class="action-link" href="departments.php?delete=<?= $row['id'] ?>" onclick="return confirm('Устгах уу?')">Устгах</a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>
</div>

<?php if(isset($_GET['edit'])): 
    $id = intval($_GET['edit']);
    $dep = $conn->query("SELECT * FROM departments WHERE id=$id")->fetch_assoc();
?>
<div class="edit-form">
    <h3>Салбар засах</h3>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $dep['id'] ?>">
        <input type="text" name="name" value="<?= htmlspecialchars($dep['name']) ?>" required>
        <input type="file" name="image" accept="image/*">

        <?php if(!empty($dep['image'])): ?>
            <p>Одоогийн зураг:</p>
            <img src="../uploads/<?= htmlspecialchars($dep['image']) ?>" class="dep-img">
        <?php endif; ?>

        <br><br>
        <button type="submit" name="update">Шинэчлэх</button>
    </form>
</div>
<?php endif; ?>

</div>
</body>
</html>
