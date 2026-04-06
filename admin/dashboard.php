<?php
session_start();
require '../db.php';

// Салбар тус бүрийн эд хөрөнгийн тоо авах
$dept_counts = $conn->query("
    SELECT d.name AS department_name, COUNT(i.id) AS total
    FROM departments d
    LEFT JOIN inventory i ON i.department_id = d.id
    GROUP BY d.id
    ORDER BY d.name
");

$labels = [];
$data = [];
while($row = $dept_counts->fetch_assoc()) {
    $labels[] = $row['department_name'];
    $data[] = $row['total'];
}

// Статистик мэдээлэл авах
$total_inventory = $conn->query("SELECT COUNT(*) as count FROM inventory")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_departments = $conn->query("SELECT COUNT(*) as count FROM departments")->fetch_assoc()['count'];

// inventory хүснэгт дээр request_status='pending' гээр тоолдог
$pending_requests = $conn->query("
    SELECT COUNT(*) as count 
    FROM inventory 
    WHERE request_status='pending'
")->fetch_assoc()['count'];

?>
<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Админ Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

body { 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    display: flex; 
    min-height: 100vh; 
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* Sidebar */
.sidebar { 
    width: 260px; 
    background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%);
    color: white; 
    display: flex; 
    flex-direction: column; 
    padding: 0;
    box-shadow: 4px 0 20px rgba(0,0,0,0.1);
    position: fixed;
    height: 100vh;
    overflow-y: auto;
    z-index: 1000;
    transition: transform 0.3s ease;
}

.sidebar-header {
    text-align: center;
    padding: 30px 20px;
    background: rgba(255,255,255,0.1);
}

.sidebar-logo {
    width: 80px;
    height: 80px;
    margin: 0 auto 15px;
    border-radius: 50%;
    border: 3px solid rgba(255,255,255,0.3);
    object-fit: cover;
}

.sidebar h2 {
    font-size: 22px;
    font-weight: 600;
}

.sidebar-menu { padding: 20px 0; flex: 1; }

.sidebar a {
    text-decoration: none;
    color: rgba(255,255,255,0.9);
    padding: 14px 25px;
    margin: 5px 15px;
    border-radius: 10px;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 12px;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}

.sidebar a.active {
    background: rgba(255,255,255,0.3);
    font-weight: 600;
}

/* Mobile Menu Toggle Button */
.menu-toggle {
    display: none;
    position: fixed;
    top: 15px;
    left: 15px;
    z-index: 1100;
    background: #1e3c72;
    color: white;
    border: none;
    width: 50px;
    height: 50px;
    border-radius: 12px;
    font-size: 24px;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

/* Overlay for mobile */
.overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 999;
}

/* Main Content */
.main-content {
    flex: 1;
    padding: 30px 40px;
    margin-left: 260px;
    background: #f8f9fd;
    min-height: 100vh;
}

.header {
    background: white;
    padding: 25px 30px;
    border-radius: 15px;
    box-shadow: 0 2px 20px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.header h1 { 
    font-size: 32px; 
    color: #1e3c72;
    word-wrap: break-word;
}

.header p {
    color: #666;
    margin-top: 5px;
}

/* Dashboard Cards */
.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.card-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    margin-bottom: 15px;
    color: white;
}

.card-icon.blue { background: #667eea; }
.card-icon.green { background: #38ef7d; }
.card-icon.orange { background: #f5576c; }
.card-icon.purple { background: #4facfe; }

.card h3 {
    font-size: 16px;
    color: #666;
    margin-bottom: 8px;
}

.card .number {
    font-size: 36px;
    font-weight: 700;
    color: #1e3c72;
}

.chart-container {
    background: white;
    padding: 30px;
    border-radius: 15px;
    margin-top: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.chart-container h2 {
    color: #1e3c72;
    margin-bottom: 20px;
    font-size: 20px;
}

/* ============ RESPONSIVE DESIGN ============ */

/* Tablets */
@media (max-width: 1200px) {
    .dashboard-cards {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .main-content {
        padding: 25px;
    }
    
    .header h1 {
        font-size: 26px;
    }
}

/* Mobile Landscape / Small Tablets */
@media (max-width: 992px) {
    .menu-toggle {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .sidebar {
        transform: translateX(-100%);
    }
    
    .sidebar.active {
        transform: translateX(0);
    }
    
    .overlay.active {
        display: block;
    }
    
    .main-content {
        margin-left: 0;
        padding: 80px 20px 30px;
    }
    
    .header {
        padding: 20px;
    }
    
    .header h1 {
        font-size: 22px;
    }
    
    .chart-container {
        padding: 20px;
    }
}

/* Mobile Portrait */
@media (max-width: 600px) {
    .dashboard-cards {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .card {
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 20px;
    }
    
    .card-icon {
        width: 50px;
        height: 50px;
        font-size: 22px;
        margin-bottom: 0;
        flex-shrink: 0;
    }
    
    .card-content {
        flex: 1;
    }
    
    .card h3 {
        font-size: 14px;
    }
    
    .card .number {
        font-size: 28px;
    }
    
    .header h1 {
        font-size: 20px;
    }
    
    .header p {
        font-size: 14px;
    }
    
    .chart-container h2 {
        font-size: 18px;
    }
    
    .main-content {
        padding: 80px 15px 30px;
    }
}

/* Very Small Screens */
@media (max-width: 400px) {
    .sidebar {
        width: 100%;
    }
    
    .sidebar h2 {
        font-size: 18px;
    }
    
    .sidebar a {
        padding: 12px 20px;
        font-size: 14px;
    }
    
    .card .number {
        font-size: 24px;
    }
    
    .header h1 {
        font-size: 18px;
    }
}
</style>
</head>

<body>

<!-- Mobile Menu Toggle -->
<button class="menu-toggle" onclick="toggleSidebar()">
    <i class="fas fa-bars" id="menuIcon"></i>
</button>

<!-- Overlay -->
<div class="overlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="../uploads/logo.png" class="sidebar-logo" onerror="this.style.display='none'">
        <h2>Админ Систем</h2>
    </div>

    <div class="sidebar-menu">
        <a href="dashboard.php" class="active"><i class="fas fa-chart-line"></i>Dashboard</a>
        <a href="users.php"><i class="fas fa-users"></i>Хэрэглэгчид</a>
        <a href="departments.php"><i class="fas fa-building"></i>Салбар/Сургууль</a>
        <a href="inventory.php"><i class="fas fa-box"></i>Эд хөрөнгө</a>
        <a href="request_inventory.php"><i class="fas fa-clipboard-list"></i>Актлах хүсэлтүүд</a>
        <a href="report.php"><i class="fas fa-file-alt"></i>Тайлан</a>
        <a href="../logout.php"><i class="fas fa-sign-out-alt"></i>Гарах</a>
    </div>
</div>

<div class="main-content">

    <div class="header">
        <h1>👋 Сайн байна уу, Админ</h1>
        <p>Системийн статистикийн тойм</p>
    </div>

    <!-- Cards -->
    <div class="dashboard-cards">

        <div class="card" onclick="location.href='inventory.php'">
            <div class="card-icon blue"><i class="fas fa-box"></i></div>
            <div class="card-content">
                <h3>Нийт эд хөрөнгө</h3>
                <div class="number"><?= $total_inventory ?></div>
            </div>
        </div>

        <div class="card" onclick="location.href='users.php'">
            <div class="card-icon green"><i class="fas fa-users"></i></div>
            <div class="card-content">
                <h3>Хэрэглэгчид</h3>
                <div class="number"><?= $total_users ?></div>
            </div>
        </div>

        <div class="card" onclick="location.href='departments.php'">
            <div class="card-icon orange"><i class="fas fa-building"></i></div>
            <div class="card-content">
                <h3>Салбар/Сургууль</h3>
                <div class="number"><?= $total_departments ?></div>
            </div>
        </div>

        <div class="card" onclick="location.href='request_inventory.php'">
            <div class="card-icon purple"><i class="fas fa-clock"></i></div>
            <div class="card-content">
                <h3>Хүлээгдэж буй хүсэлт</h3>
                <div class="number"><?= $pending_requests ?></div>
            </div>
        </div>

    </div>

    <!-- Chart -->
    <div class="chart-container">
        <h2>📊 Сургуулийн эд хөрөнгийн тоо</h2>
        <canvas id="inventoryChart"></canvas>
    </div>

</div>

<script>
// Sidebar Toggle for Mobile
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.querySelector('.overlay');
    const menuIcon = document.getElementById('menuIcon');
    
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
    
    if (sidebar.classList.contains('active')) {
        menuIcon.classList.remove('fa-bars');
        menuIcon.classList.add('fa-times');
    } else {
        menuIcon.classList.remove('fa-times');
        menuIcon.classList.add('fa-bars');
    }
}

// Chart Configuration
const ctx = document.getElementById('inventoryChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Эд хөрөнгийн тоо',
            data: <?= json_encode($data) ?>,
            backgroundColor: 'rgba(102,126,234,0.8)',
            borderColor: 'rgba(102,126,234,1)',
            borderWidth: 2,
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        aspectRatio: window.innerWidth < 600 ? 1.2 : 2,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: '#1e3c72',
                padding: 12,
                titleFont: { size: 14 },
                bodyFont: { size: 13 }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1,
                    font: { size: 12 }
                },
                grid: {
                    color: 'rgba(0,0,0,0.05)'
                }
            },
            x: {
                ticks: {
                    font: { 
                        size: window.innerWidth < 600 ? 10 : 12 
                    },
                    maxRotation: 45,
                    minRotation: 0
                },
                grid: {
                    display: false
                }
            }
        }
    }
});

// Handle resize
window.addEventListener('resize', function() {
    const chart = Chart.getChart('inventoryChart');
    if (chart) {
        chart.options.aspectRatio = window.innerWidth < 600 ? 1.2 : 2;
        chart.options.scales.x.ticks.font.size = window.innerWidth < 600 ? 10 : 12;
        chart.resize();
    }
});
options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#f0f0f0'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    };
</script>

</body>
</html>