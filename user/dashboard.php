<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

$user_id = $_SESSION['user_id'];
// Хэрэглэгчийн эд хөрөнгийн тоо (owner_id ашиглана)
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM inventory WHERE owner_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$inventory_count = $result->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title>Хэрэглэгч Dashboard</title>
<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    display: flex;
    min-height: 100vh;
    background: #f0f2f5;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background: #004080;
    color: white;
    display: flex;
    flex-direction: column;
    padding-top: 20px;
}
.sidebar h2 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 20px;
}
.sidebar a {
    text-decoration: none;
    color: white;
    padding: 12px 20px;
    margin: 5px 10px;
    border-radius: 5px;
    transition: background 0.3s;
}
.sidebar a:hover {
    background: #0066cc;
}

/* Main content */
.main-content {
    flex: 1;
    padding: 30px;
}
h1 {
    color: #004080;
    margin-bottom: 20px;
}

/* Dashboard cards */
.dashboard-cards {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}
.card {
    background: white;
    flex: 1 1 200px;
    padding: 25px 20px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    text-align: center;
    font-weight: bold;
    color: #004080;
    cursor: pointer;
    transition: 0.3s;
}
.card:hover {
    background: #0073e6;
    color: white;
    transform: translateY(-5px);
}
.card .number {
    font-size: 28px;
    margin-top: 10px;
    color: #004080;
}
.card:hover .number {
    color: white;
}
</style>
</head>
<body>
<?php include 'sidebar.php'; ?>

<div class="main-content">
<h1>Хэрэглэгч Dashboard</h1>
<div class="dashboard-cards">
    <div class="card" onclick="location.href='inventory.php'">
        Миний эд хөрөнгө
        <div class="number"><?= $inventory_count ?></div>
    </div>
</div>
</div>
</body>
</html>
