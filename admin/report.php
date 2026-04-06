<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

require '../db.php';

// ==============================
// 1. Filter: он/сар, сургууль, төрөл
// ==============================
$filter_month = isset($_GET['month']) ? trim($_GET['month']) : "";
$filter_department = isset($_GET['department']) ? (int)$_GET['department'] : 0;
$type_filter = isset($_GET['type']) ? trim($_GET['type']) : "";

$allowed_types = ['Ширээ', 'Сандал', 'Компьютер', 'Дэлгэц', 'Зурагт', 'Проектор'];

$type_map = [
    'Ширээ' => ['ширээ', 'table', 'desk', 'оффис ширээ', 'сурагчийн ширээ'],
    'Сандал' => ['сандал', 'chair', 'оффис сандал', 'сурагчийн сандал'],
    'Компьютер' => ['компьютер', 'computer', 'desktop', 'pc', 'cpu', 'суурин компьютер', 'зөөврийн компьютер', 'laptop'],
    'Дэлгэц' => ['дэлгэц', 'monitor', 'screen', 'display', 'ухаалаг дэлгэц', 'smart display', 'led дэлгэц', 'lcd дэлгэц', 'touch display'],
    'Зурагт' => ['зурагт', 'tv', 'television', 'smart tv', 'ухаалаг зурагт'],
    'Проектор' => ['проектор', 'projector']
];

$year = "";
$month = "";
$conditions = [];

if ($filter_month !== "" && preg_match('/^\d{4}-\d{2}$/', $filter_month)) {
    $year = substr($filter_month, 0, 4);
    $month = substr($filter_month, 5, 2);
    $conditions[] = "YEAR(i.created_at) = '$year' AND MONTH(i.created_at) = '$month'";
}

if ($filter_department > 0) {
    $conditions[] = "i.department_id = '$filter_department'";
}

if ($type_filter !== "" && isset($type_map[$type_filter])) {
    $type_search_parts = [];

    foreach ($type_map[$type_filter] as $keyword) {
        $keyword = mb_strtolower(trim($keyword), 'UTF-8');
        $keyword = $conn->real_escape_string($keyword);

        $type_search_parts[] = "LOWER(TRIM(i.name)) LIKE '%$keyword%'";
        $type_search_parts[] = "LOWER(TRIM(COALESCE(i.category,''))) LIKE '%$keyword%'";
    }

    $conditions[] = "(" . implode(" OR ", $type_search_parts) . ")";
}

$where_clause = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

// ==============================
// 2. Графикийн query
// ==============================
$dept_counts_conditions = [];

if ($filter_month !== "" && preg_match('/^\d{4}-\d{2}$/', $filter_month)) {
    $dept_counts_conditions[] = "YEAR(i.created_at) = '$year' AND MONTH(i.created_at) = '$month'";
}

if ($filter_department > 0) {
    $dept_counts_conditions[] = "i.department_id = '$filter_department'";
}

if ($type_filter !== "" && isset($type_map[$type_filter])) {
    $type_search_parts = [];

    foreach ($type_map[$type_filter] as $keyword) {
        $keyword = mb_strtolower(trim($keyword), 'UTF-8');
        $keyword = $conn->real_escape_string($keyword);

        $type_search_parts[] = "LOWER(TRIM(i.name)) LIKE '%$keyword%'";
        $type_search_parts[] = "LOWER(TRIM(COALESCE(i.category,''))) LIKE '%$keyword%'";
    }

    $dept_counts_conditions[] = "(" . implode(" OR ", $type_search_parts) . ")";
}

$dept_counts_where = !empty($dept_counts_conditions)
    ? "WHERE " . implode(" AND ", $dept_counts_conditions)
    : "";

$dept_counts_query = "
    SELECT 
        d.name AS department_name,
        COALESCE(i.category, 'Тодорхойгүй') AS category,
        COALESCE(SUM(i.quantity), 0) AS total
    FROM departments d
    LEFT JOIN inventory i ON i.department_id = d.id
    $dept_counts_where
    GROUP BY d.id, d.name, COALESCE(i.category, 'Тодорхойгүй')
    ORDER BY d.name ASC, category ASC
";
$dept_counts = $conn->query($dept_counts_query);

// ==============================
// 3. Нийт үзүүлэлтүүд
// ==============================
$total_inventory_query = "
    SELECT COALESCE(SUM(i.quantity), 0) AS total
    FROM inventory i
    $where_clause
";
$total_inventory_result = $conn->query($total_inventory_query);
$total_inventory = $total_inventory_result ? (int)$total_inventory_result->fetch_assoc()['total'] : 0;

$total_users_result = $conn->query("SELECT COUNT(*) AS count FROM users");
$total_users = $total_users_result ? (int)$total_users_result->fetch_assoc()['count'] : 0;

$total_departments_result = $conn->query("SELECT COUNT(*) AS count FROM departments");
$total_departments = $total_departments_result ? (int)$total_departments_result->fetch_assoc()['count'] : 0;

$pending_requests_result = $conn->query("SELECT COUNT(*) AS count FROM inventory WHERE request_status = 'pending'");
$pending_requests = $pending_requests_result ? (int)$pending_requests_result->fetch_assoc()['count'] : 0;

// ==============================
// 4. Графикийн өгөгдөл
// ==============================
$labels = [];
$data = [];

if ($dept_counts && $dept_counts->num_rows > 0) {
    while ($row = $dept_counts->fetch_assoc()) {
        $labels[] = $row['department_name'] . ' - ' . $row['category'];
        $data[] = (int)$row['total'];
    }
}

// ==============================
// 5. Сүүлд нэмэгдсэн 10 эд хөрөнгө
// ==============================
$latest_query = "
    SELECT 
        i.name,
        COALESCE(i.category, 'Тодорхойгүй') AS category,
        COALESCE(i.quantity, 1) AS quantity,
        d.name AS department_name,
        i.created_at
    FROM inventory i
    LEFT JOIN departments d ON i.department_id = d.id
    $where_clause
    ORDER BY i.created_at DESC
    LIMIT 10
";
$latest_items = $conn->query($latest_query);

// ==============================
// 6. Албан ёсны тайлангийн query
// ==============================
$inventory_report_query = "
    SELECT
        MIN(i.id) AS id,
        i.name,
        COALESCE(i.category, 'Тодорхойгүй') AS category,
        d.name AS department_name,
        COALESCE(SUM(i.quantity), 0) AS total_quantity,
        MAX(i.created_at) AS created_at
    FROM inventory i
    LEFT JOIN departments d ON i.department_id = d.id
    $where_clause
    GROUP BY i.name, COALESCE(i.category, 'Тодорхойгүй'), d.name
    ORDER BY total_quantity DESC, i.name ASC
";
$inventory_report = $conn->query($inventory_report_query);

// ==============================
// 7. Нийт дүн тооцоолох
// ==============================
$total_quantity = 0;
$total_items = 0;
$report_data = [];

if ($inventory_report && $inventory_report->num_rows > 0) {
    while ($row = $inventory_report->fetch_assoc()) {
        $report_data[] = $row;
        $total_items++;
        $total_quantity += (int)$row['total_quantity'];
    }
}

// ==============================
// 8. Сургууль/салбарын нэр
// ==============================
$selected_department_name = "Бүх салбар";

if ($filter_department > 0) {
    $dept_name_result = $conn->query("SELECT name FROM departments WHERE id = '$filter_department' LIMIT 1");
    if ($dept_name_result && $dept_name_result->num_rows > 0) {
        $selected_department_name = $dept_name_result->fetch_assoc()['name'];
    }
}

// ==============================
// 9. Огноо, дугаар
// ==============================
$report_date = date('Y оны m сарын d өдөр');
$report_number = 'ХБТ-' . date('Y-m-d') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Тайлан</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body{
            margin:0;
            font-family:'Segoe UI', Arial, sans-serif;
            display:flex;
            min-height:100vh;
            background:#f3f6fc;
        }

        .sidebar{
            width:250px;
            background:linear-gradient(180deg,#1e3c72,#2a5298);
            color:white;
            min-height:100vh;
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
            object-fit:contain;
            background:#fff;
            padding:5px;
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

        .sidebar a.active{
            background:rgba(255,255,255,0.2);
            font-weight:600;
        }

        .main-content{
            margin-left:250px;
            padding:40px;
            width:calc(100% - 250px);
            box-sizing:border-box;
        }

        h1{
            color:#1e3c72;
            margin-bottom:20px;
        }

        h1 + p{
            color:#666;
            margin-bottom:30px;
        }

        .dashboard-cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-bottom:30px;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:12px;
            box-shadow:0 8px 20px rgba(0,0,0,0.08);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
            box-shadow:0 12px 25px rgba(0,0,0,0.12);
        }

        .card-icon{
            width:60px;
            height:60px;
            border-radius:12px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:26px;
            margin-bottom:15px;
            color:white;
        }

        .card-icon.blue{background:linear-gradient(135deg,#667eea,#764ba2);}
        .card-icon.green{background:linear-gradient(135deg,#38ef7d,#11998e);}
        .card-icon.orange{background:linear-gradient(135deg,#f5576c,#f093fb);}
        .card-icon.purple{background:linear-gradient(135deg,#4facfe,#00f2fe);}

        .card h3{
            margin-bottom:10px;
            font-size:15px;
            color:#555;
            font-weight:500;
        }

        .card .number{
            font-size:28px;
            font-weight:700;
            color:#1e3c72;
        }

        .filter-box{
            background:white;
            padding:20px;
            border-radius:12px;
            margin-bottom:30px;
            box-shadow:0 8px 20px rgba(0,0,0,0.08);
        }

        .filter-box form{
            display:flex;
            align-items:center;
            gap:12px;
            flex-wrap:wrap;
        }

        .filter-box label{
            font-weight:600;
            color:#1e3c72;
            font-size:14px;
        }

        .filter-box select,
        .filter-box input[type="month"]{
            padding:8px 12px;
            border-radius:6px;
            border:1px solid #e0e0e0;
            background:#fafafa;
            font-size:14px;
            color:#333;
        }

        .filter-box button{
            padding:8px 20px;
            background:linear-gradient(135deg,#1e3c72,#2a5298);
            color:white;
            border:none;
            border-radius:6px;
            cursor:pointer;
            font-size:14px;
            font-weight:600;
            transition:0.3s;
        }

        .filter-box button:hover{
            transform:translateY(-2px);
            box-shadow:0 4px 12px rgba(30,60,114,0.3);
        }

        .filter-box a{
            text-decoration:none;
        }

        .filter-box a button{
            background:#fff;
            color:#1e3c72;
            border:1px solid #1e3c72;
        }

        .filter-box a button:hover{
            background:#f8f9fa;
        }

        .chart-container{
            background:white;
            padding:30px;
            border-radius:12px;
            margin-bottom:30px;
            box-shadow:0 8px 20px rgba(0,0,0,0.08);
        }

        .chart-container h2{
            color:#1e3c72;
            margin-bottom:20px;
            font-size:20px;
        }

        h2.table-title{
            color:#1e3c72;
            margin-bottom:20px;
            font-size:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            border-radius:12px;
            overflow:hidden;
            box-shadow:0 8px 20px rgba(0,0,0,0.08);
            margin-bottom:30px;
        }

        th{
            background:linear-gradient(135deg,#1e3c72,#2a5298);
            color:white;
            padding:15px;
            text-align:left;
            font-size:13px;
            font-weight:600;
            text-transform:uppercase;
        }

        td{
            padding:15px;
            border-bottom:1px solid #f0f0f0;
            color:#555;
        }

        tr:last-child td{
            border-bottom:none;
        }

        tr:hover td{
            background:#f8f9fa;
        }

        .report-header{
            display:flex;
            justify-content:flex-end;
            margin-bottom:20px;
        }

        .print-btn{
            padding:10px 20px;
            background:linear-gradient(135deg,#1e3c72,#2a5298);
            color:white;
            border:none;
            border-radius:6px;
            cursor:pointer;
            font-size:14px;
            font-weight:600;
            display:flex;
            align-items:center;
            gap:8px;
            transition:0.3s;
        }

        .print-btn:hover{
            transform:translateY(-2px);
            box-shadow:0 4px 12px rgba(30,60,114,0.3);
        }

        .official-report{
            background:white;
            padding:40px;
            border-radius:12px;
            box-shadow:0 8px 20px rgba(0,0,0,0.08);
            margin-top:30px;
        }

        .report-title-section{
            text-align:center;
            margin-bottom:30px;
        }

        .report-header-top{
            display:flex;
            align-items:center;
            justify-content:center;
            gap:24px;
            margin-bottom:20px;
            flex-wrap:wrap;
        }

        .report-logo{
            width:130px;
            height:130px;
            object-fit:contain;
            border-radius:50%;
            background:white;
            padding:8px;
            border:3px solid #1e3c72;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

        .report-title-text{
            text-align:center;
        }

        .report-title-text h1{
            color:#1e3c72;
            font-size:24px;
            margin:0 0 10px 0;
            font-weight:700;
        }

        .report-title-text h2{
            color:#2a5298;
            font-size:18px;
            margin:0;
            font-weight:600;
        }

        .report-info{
            background:#f8f9fa;
            padding:20px;
            border-radius:8px;
            margin-bottom:30px;
            border-left:4px solid #1e3c72;
        }

        .report-info-row{
            display:flex;
            gap:40px;
            margin-bottom:10px;
            flex-wrap:wrap;
        }

        .report-info-row:last-child{
            margin-bottom:0;
        }

        .info-item{
            flex:1;
            display:flex;
            gap:10px;
            min-width:250px;
        }

        .info-item label{
            font-weight:600;
            color:#1e3c72;
            min-width:150px;
        }

        .info-item span{
            color:#333;
        }

        .report-summary{
            background:linear-gradient(135deg,#1e3c72,#2a5298);
            color:white;
            padding:20px;
            border-radius:8px;
            margin-bottom:30px;
        }

        .summary-box{
            display:flex;
            justify-content:space-around;
            flex-wrap:wrap;
            gap:20px;
        }

        .summary-item{
            text-align:center;
        }

        .summary-label{
            display:block;
            font-size:14px;
            margin-bottom:5px;
            opacity:0.9;
        }

        .summary-value{
            display:block;
            font-size:24px;
            font-weight:700;
        }

        .report-table-container{
            margin-bottom:40px;
            overflow-x:auto;
        }

        .report-table{
            border:2px solid #1e3c72;
            margin-bottom:0;
        }

        .report-table th{
            background:#1e3c72;
            color:white;
            padding:12px;
            text-align:center;
            font-size:12px;
            font-weight:600;
            border:1px solid #2a5298;
        }

        .report-table td{
            padding:10px;
            border:1px solid #e0e0e0;
            color:#333;
            font-size:13px;
        }

        .report-table .total-row{
            background:#1e3c72;
            color:white;
        }

        .report-table .total-row td{
            color:white;
            border-color:#2a5298;
            font-weight:bold;
        }

        .report-signatures{
            display:flex;
            justify-content:space-between;
            margin-top:60px;
            flex-wrap:wrap;
            gap:20px;
        }

        .signature-section{
            flex:1;
            min-width:200px;
            text-align:center;
        }

        .signature-section h3{
            color:#1e3c72;
            font-size:14px;
            margin-bottom:40px;
            font-weight:600;
        }

        .signature-box{
            margin-bottom:10px;
        }

        .signature-line{
            height:40px;
            border-bottom:1px solid #333;
            margin-bottom:10px;
        }

        .signature-box span{
            font-size:12px;
            color:#666;
        }

        .date-line{
            font-size:12px;
            color:#666;
        }

        .report-footer{
            margin-top:40px;
            padding-top:20px;
            border-top:2px solid #e0e0e0;
            text-align:center;
        }

        .report-footer p{
            color:#666;
            font-size:12px;
            font-style:italic;
        }

        @media print{
            .sidebar,
            .dashboard-cards,
            .filter-box,
            .chart-container,
            .report-header,
            h2.table-title,
            table:not(.report-table){
                display:none;
            }

            .main-content{
                margin:0;
                padding:0;
                width:100%;
            }

            h1, h1 + p{
                display:none;
            }

            .official-report{
                box-shadow:none;
                padding:20px;
                margin:0;
            }

            body{
                background:white;
            }

            .report-table th,
            .report-table td{
                border:1px solid #333;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <img src="../uploads/logo_izu.png" class="sidebar-logo" alt="ИЗОУИС лого">
        <h2>Админ</h2>
    </div>
    <a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
    <a href="users.php"><i class="fas fa-users"></i> Хэрэглэгчид</a>
    <a href="departments.php"><i class="fas fa-building"></i> Салбар/Сургууль</a>
    <a href="inventory.php"><i class="fas fa-box"></i> Эд хөрөнгө</a>
    <a href="request_inventory.php"><i class="fas fa-clipboard-list"></i> Актлах хүсэлтүүд</a>
    <a href="report.php" class="active"><i class="fas fa-file-alt"></i> Тайлан</a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Гарах</a>
</div>

<div class="main-content">
    <h1>📊 Тайлан</h1>
    <p>Салбар тус бүрийн эд хөрөнгө, ангилалын статистик</p>

    <div class="dashboard-cards">
        <div class="card">
            <div class="card-icon blue"><i class="fas fa-box"></i></div>
            <h3>Нийт эд хөрөнгө /ширхэг/</h3>
            <div class="number"><?= number_format($total_inventory) ?></div>
        </div>
        <div class="card">
            <div class="card-icon green"><i class="fas fa-users"></i></div>
            <h3>Хэрэглэгчид</h3>
            <div class="number"><?= number_format($total_users) ?></div>
        </div>
        <div class="card">
            <div class="card-icon orange"><i class="fas fa-building"></i></div>
            <h3>Салбар/Сургууль</h3>
            <div class="number"><?= number_format($total_departments) ?></div>
        </div>
        <div class="card">
            <div class="card-icon purple"><i class="fas fa-clock"></i></div>
            <h3>Хүлээгдэж буй хүсэлт</h3>
            <div class="number"><?= number_format($pending_requests) ?></div>
        </div>
    </div>

    <div class="filter-box">
        <form method="GET">
            <label>Он / сар:</label>
            <input type="month" name="month" value="<?= htmlspecialchars($filter_month) ?>">

            <label>Сургууль:</label>
            <select name="department">
                <option value="">Бүх сургууль</option>
                <?php
                $dept_result = $conn->query("SELECT id, name FROM departments ORDER BY name ASC");
                if ($dept_result && $dept_result->num_rows > 0):
                    while ($d = $dept_result->fetch_assoc()):
                        $selected = ($filter_department == (int)$d['id']) ? "selected" : "";
                ?>
                    <option value="<?= (int)$d['id'] ?>" <?= $selected ?>>
                        <?= htmlspecialchars($d['name']) ?>
                    </option>
                <?php
                    endwhile;
                endif;
                ?>
            </select>

            <label>Төрөл:</label>
            <select name="type">
                <option value="">Бүх төрөл</option>
                <option value="Ширээ" <?= ($type_filter === "Ширээ") ? "selected" : "" ?>>Ширээ</option>
                <option value="Сандал" <?= ($type_filter === "Сандал") ? "selected" : "" ?>>Сандал</option>
                <option value="Компьютер" <?= ($type_filter === "Компьютер") ? "selected" : "" ?>>Компьютер</option>
                <option value="Дэлгэц" <?= ($type_filter === "Дэлгэц") ? "selected" : "" ?>>Дэлгэц</option>
                <option value="Зурагт" <?= ($type_filter === "Зурагт") ? "selected" : "" ?>>Зурагт</option>
                <option value="Проектор" <?= ($type_filter === "Проектор") ? "selected" : "" ?>>Проектор</option>
            </select>

            <button type="submit">Шүүх</button>
            <a href="report.php"><button type="button">Арилгах</button></a>
        </form>
    </div>

    <div class="chart-container">
        <h2>Салбар / Ангилал тус бүрийн эд хөрөнгө</h2>
        <canvas id="inventoryChart"></canvas>
    </div>

    <h2 class="table-title">Сүүлд нэмэгдсэн 10 эд хөрөнгө</h2>
    <table>
        <thead>
            <tr>
                <th>Эд хөрөнгө</th>
                <th>Ангилал</th>
                <th>Ширхэг</th>
                <th>Сургууль/Салбар</th>
                <th>Нэмэгдсэн огноо</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($latest_items && $latest_items->num_rows > 0): ?>
                <?php while ($item = $latest_items->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= htmlspecialchars($item['category']) ?></td>
                        <td><?= (int)$item['quantity'] ?></td>
                        <td><?= htmlspecialchars($item['department_name']) ?></td>
                        <td><?= htmlspecialchars($item['created_at']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center;">Мэдээлэл олдсонгүй.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="report-header">
        <button onclick="window.print()" class="print-btn">
            <i class="fas fa-print"></i> Хэвлэх
        </button>
    </div>

    <div class="official-report" id="official-report">
        <div class="report-title-section">
            <div class="report-header-top">
                <img src="../uploads/logo_izu.png" class="report-logo" alt="Их Засаг их сургуулийн лого">
                <div class="report-title-text">
                    <h1>АЛБАН ЁСНЫ ХӨРӨНГИЙН БҮРТГЭЛИЙН ТАЙЛАН</h1>
                    <h2>ХӨРӨНГИЙН БАТАЛГААЖУУЛАЛТЫН ДҮГНЭЛТ</h2>
                </div>
            </div>
        </div>

        <div class="report-info">
            <div class="report-info-row">
                <div class="info-item">
                    <label>Тайлангийн дугаар:</label>
                    <span><?= htmlspecialchars($report_number) ?></span>
                </div>
                <div class="info-item">
                    <label>Огноо:</label>
                    <span><?= htmlspecialchars($report_date) ?></span>
                </div>
            </div>

            <?php if ($filter_month !== "" || $filter_department > 0 || $type_filter !== ""): ?>
            <div class="report-info-row">
                <div class="info-item">
                    <label>Шүүлтүүр:</label>
                    <span>
                        <?php
                        $filter_parts = [];

                        if ($filter_month !== "") {
                            $filter_parts[] = htmlspecialchars($year . ' оны ' . $month . '-р сар');
                        }
                        if ($filter_department > 0) {
                            $filter_parts[] = htmlspecialchars($selected_department_name);
                        }
                        if ($type_filter !== "") {
                            $filter_parts[] = htmlspecialchars($type_filter);
                        }

                        echo implode(' / ', $filter_parts);
                        ?>
                    </span>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="report-summary">
            <div class="summary-box">
                <div class="summary-item">
                    <span class="summary-label">Нийт төрлийн тоо:</span>
                    <span class="summary-value"><?= number_format($total_items) ?></span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Нийт ширхэг:</span>
                    <span class="summary-value"><?= number_format($total_quantity) ?></span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Тайлант он/сар:</span>
                    <span class="summary-value">
                        <?= $filter_month !== "" ? htmlspecialchars($year . ' оны ' . $month . '-р сар') : 'Бүх хугацаа' ?>
                    </span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Салбар/Сургууль:</span>
                    <span class="summary-value"><?= htmlspecialchars($selected_department_name) ?></span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Төрөл:</span>
                    <span class="summary-value"><?= $type_filter !== "" ? htmlspecialchars($type_filter) : 'Бүх төрөл' ?></span>
                </div>
            </div>
        </div>

        <div class="report-table-container">
            <table class="report-table">
                <thead>
                    <tr>
                        <th style="width:8%">№</th>
                        <th style="width:26%">Эд хөрөнгийн нэр</th>
                        <th style="width:15%">Ангилал</th>
                        <th style="width:19%">Салбар/Сургууль</th>
                        <th style="width:10%">Ширхэг</th>
                        <th style="width:12%">Сүүлд нэмэгдсэн</th>
                        <th style="width:10%">Төлөв</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($report_data)): ?>
                        <?php $count = 1; ?>
                        <?php foreach ($report_data as $item): ?>
                            <tr>
                                <td style="text-align:center;"><?= $count++ ?></td>
                                <td><?= htmlspecialchars($item['name']) ?></td>
                                <td><?= htmlspecialchars($item['category']) ?></td>
                                <td><?= htmlspecialchars($item['department_name']) ?></td>
                                <td style="text-align:center; font-weight:bold;"><?= (int)$item['total_quantity'] ?></td>
                                <td><?= htmlspecialchars($item['created_at']) ?></td>
                                <td style="text-align:center;">
                                    <span style="background:#4caf50; color:white; padding:4px 8px; border-radius:4px; font-size:11px;">
                                        Идэвхитэй
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align:center;">Тайлангийн мэдээлэл олдсонгүй.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td colspan="4" style="text-align:center;">НИЙТ</td>
                        <td style="text-align:center;"><?= number_format($total_quantity) ?></td>
                        <td colspan="2" style="text-align:center;"><?= number_format($total_items) ?> төрөл</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="report-signatures">
            <div class="signature-section">
                <h3>ХӨРӨНГИЙН ХАРИУЦАГЧ</h3>
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <span>Гарын үсэг / Албан тэмдэг</span>
                </div>
                <div class="date-line">Огноо: ___________</div>
            </div>

            <div class="signature-section">
                <h3>ТООЦООНЫ ХАРИУЦАГЧ</h3>
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <span>Гарын үсэг / Албан тэмдэг</span>
                </div>
                <div class="date-line">Огноо: ___________</div>
            </div>

            <div class="signature-section">
                <h3>ДЭРГЭДЭХ ШАЛГАН БАТАЛГААЖУУЛСАН АЛБАН ТУШААЛТАН</h3>
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <span>Гарын үсэг / Албан тэмдэг</span>
                </div>
                <div class="date-line">Огноо: ___________</div>
            </div>
        </div>

        <div class="report-footer">
            <p>Энэхүү тайланг тухайн өдрийн байдлаар зөв бүрэн боловсруулсан бөгөөд агуулгын хариуцлагыг хүлээнэ.</p>
        </div>
    </div>
</div>

<script>
const chartLabels = <?= json_encode($labels, JSON_UNESCAPED_UNICODE) ?>;
const chartData = <?= json_encode($data, JSON_UNESCAPED_UNICODE) ?>;

const chartCanvas = document.getElementById('inventoryChart');
if (chartCanvas) {
    new Chart(chartCanvas, {
        type: 'bar',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Эд хөрөнгийн тоо',
                data: chartData,
                backgroundColor: 'rgba(30,60,114,0.8)',
                borderColor: 'rgba(30,60,114,1)',
                borderWidth: 2,
                borderRadius: 8
            }]
        },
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
        }
    });
}
</script>

</body>
</html>