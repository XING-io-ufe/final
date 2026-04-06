<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'engineer'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';
$user_id = $_SESSION['user_id'];

// Инженерийн хариуцсан эд хөрөнгөний тоо
$inventory_count = $conn->query("SELECT COUNT(*) as total FROM inventory WHERE engineer_id=$user_id")->fetch_assoc()['total'];

// Ангилал тус бүрийн тоо авах
$categories = [];
$category_counts = [];

$result = $conn->query("SELECT category, COUNT(*) as count FROM inventory WHERE engineer_id=$user_id GROUP BY category");
while($row = $result->fetch_assoc()){
    $categories[] = $row['category'];
    $category_counts[] = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title>Инженер Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { font-family: Arial, sans-serif; margin:0; display:flex; min-height:100vh; background:#f0f2f5; }
.sidebar { width:220px; background:#004080; color:white; display:flex; flex-direction:column; padding-top:20px; }
.sidebar h2{text-align:center;margin-bottom:20px;font-size:20px;}
.sidebar a{text-decoration:none;color:white;padding:12px 20px;margin:5px 10px;border-radius:5px;transition:background-color .3s;}
.sidebar a:hover{background:#0066cc;}
.main-content{flex:1;padding:30px;}
h1 { color:#004080; }
.dashboard-cards { display:flex; flex-wrap:wrap; gap:20px; margin-top:20px; }
.card { background:white; flex:1 1 200px; padding:20px; border-radius:10px; box-shadow:0 4px 15px rgba(0,0,0,0.2); text-align:center; font-weight:bold; color:#004080; transition:0.3s; cursor:pointer; }
.card:hover { background:#0073e6; color:white; transform:translateY(-5px); }
.card .number { font-size:28px; margin-top:10px; color:#004080; }
canvas { margin-top:30px; background:white; border-radius:10px; padding:20px; }
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
<h1>Инженер Dashboard</h1>
<p>Энд та өөрийн хариуцсан эд хөрөнгийн жагсаалт болон тайланг харах боломжтой.</p>

<div class="dashboard-cards">
    <div class="card" onclick="location.href='inventory.php'">
        Миний эд хөрөнгө
        <div class="number"><?= $inventory_count ?></div>
    </div>
    <div class="card" onclick="location.href='report.php'">
        Тайлан
    </div>
</div>

<h2>Эд хөрөнгөний ангилал</h2>
<canvas id="categoryChart" width="400" height="200"></canvas>

<script>
const ctx = document.getElementById('categoryChart').getContext('2d');
const categoryChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($categories) ?>,
        datasets: [{
            label: 'Эд хөрөнгөний тоо',
            data: <?= json_encode($category_counts) ?>,
            backgroundColor: 'rgba(0, 64, 128, 0.7)',
            borderColor: 'rgba(0, 64, 128, 1)',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: { beginAtZero: true, precision:0 }
        }
    }
});
</script>

</div>
</body>
</html>
