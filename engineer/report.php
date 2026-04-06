<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'engineer'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';
$user_id = $_SESSION['user_id'];

// ----------------------
// 1. Он/сар шүүлтүүр
// ----------------------
$filter_month = isset($_GET['month']) ? $_GET['month'] : "";
$where_clause = "WHERE engineer_id=$user_id";
if($filter_month!=""){
    $year = substr($filter_month,0,4);
    $month = substr($filter_month,5,2);
    $where_clause .= " AND YEAR(created_at)='$year' AND MONTH(created_at)='$month'";
}

// ----------------------
// 2. Нийт эд хөрөнгө
// ----------------------
$total_inventory = $conn->query("SELECT COUNT(*) as total FROM inventory $where_clause")->fetch_assoc()['total'];

// ----------------------
// 3. Ангилал бүрээр график
// ----------------------
$category_result = $conn->query("SELECT category, COUNT(*) as count FROM inventory $where_clause GROUP BY category");
$categories=[]; $counts=[];
while($row=$category_result->fetch_assoc()){
    $categories[]=$row['category']?:'Тодорхойгүй';
    $counts[]=$row['count'];
}

// ----------------------
// 4. Сургуулиар хуваарилалт
// ----------------------
$school_result = $conn->query("
    SELECT d.name as school, COUNT(i.id) as count 
    FROM inventory i 
    LEFT JOIN departments d ON i.department_id=d.id 
    $where_clause 
    GROUP BY d.id
");
$schools=[]; $school_counts=[];
while($row=$school_result->fetch_assoc()){
    $schools[]=$row['school']?:'Тодорхойгүй';
    $school_counts[]=$row['count'];
}

// ----------------------
// 5. Сүүлд нэмэгдсэн 10 эд хөрөнгө
// ----------------------
$latest_query = "
SELECT i.name, COALESCE(i.category,'Тодорхойгүй') as category, d.name as school, i.created_at 
FROM inventory i 
LEFT JOIN departments d ON i.department_id=d.id
$where_clause 
ORDER BY i.created_at DESC LIMIT 10
";
$latest_items = $conn->query($latest_query);

// ----------------------
// 6. CSV / XLS экспорт (Бүгд багтсан)
// ----------------------
if(isset($_GET['export'])){
    $export_type = $_GET['export'];
    $filename = "engineer_report_" . ($filter_month ?: "all");

    $data_query = "
    SELECT i.name, COALESCE(i.category,'Тодорхойгүй') as category, d.name as school, i.created_at
    FROM inventory i
    LEFT JOIN departments d ON i.department_id=d.id
    $where_clause
    ORDER BY i.created_at DESC
    ";
    $data = $conn->query($data_query);

    if($export_type=='csv'){
        header("Content-Type: text/csv; charset=utf-8");
        header("Content-Disposition: attachment; filename={$filename}.csv");
        $out = fopen("php://output","w");
        fputcsv($out, ["Эд хөрөнгө","Ангилал","Сургууль","Нэмэгдсэн огноо"]);
        while($row = $data->fetch_assoc()){
            fputcsv($out, [$row['name'],$row['category'],$row['school'],$row['created_at']]);
        }
        fclose($out);
        exit;
    }

    if($export_type=='xls'){
        $rows=[["Эд хөрөнгө","Ангилал","Сургууль","Нэмэгдсэн огноо"]];
        while($row=$data->fetch_assoc()){
            $rows[] = [$row['name'],$row['category'],$row['school'],$row['created_at']];
        }
        $xml  = '<?xml version="1.0"?>'."\n";
        $xml .= '<?mso-application progid="Excel.Sheet"?>'."\n";
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
        xmlns:o="urn:schemas-microsoft-com:office:office"
        xmlns:x="urn:schemas-microsoft-com:office:excel"
        xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
        xmlns:html="http://www.w3.org/TR/REC-html40">'."\n";
        $xml .= "<Worksheet ss:Name=\"Report\"><Table>\n";
        foreach($rows as $r){
            $xml .= "<Row>\n";
            foreach($r as $cell){
                $type = is_numeric($cell)?"Number":"String";
                $cellVal = htmlspecialchars($cell,ENT_XML1|ENT_QUOTES,'UTF-8');
                $xml .= "<Cell><Data ss:Type=\"$type\">$cellVal</Data></Cell>\n";
            }
            $xml .= "</Row>\n";
        }
        $xml .= "</Table></Worksheet></Workbook>";
        header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
        header("Content-Disposition: attachment; filename={$filename}.xls");
        echo $xml;
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="mn">
<head>
<meta charset="UTF-8">
<title>Миний Тайлан</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {font-family: Arial,sans-serif;margin:0;display:flex;min-height:100vh;background:#f0f2f5;}
.sidebar {width:220px;background:#004080;color:white;display:flex;flex-direction:column;padding-top:20px;}
.sidebar-header {text-align:center;margin-bottom:20px;}
.sidebar-logo {width:100px;height:auto;margin-bottom:10px;border-radius:8px;border:2px solid #fff;}
.sidebar h2{text-align:center;margin-bottom:20px;font-size:18px;}
.sidebar a{text-decoration:none;color:white;padding:12px 20px;margin:5px 10px;border-radius:5px;transition:background-color .3s;}
.sidebar a:hover{background:#0066cc;}
.main-content{flex:1;padding:30px;}
h1{color:#004080;}
.card-summary {background:white;padding:20px;border-radius:10px;box-shadow:0 4px 15px rgba(0,0,0,0.2);margin-bottom:20px;display:inline-block;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
table,th,td{border:1px solid #ccc;}
th,td{padding:10px;text-align:left;}
.filter-box{background:white;padding:15px;border-radius:8px;display:flex;gap:10px;align-items:center; flex-wrap:wrap; margin-bottom:20px;}
button{padding:8px 15px;background:#004080;color:white;border:none;border-radius:5px;cursor:pointer;}
button:hover{background:#0066cc;}
select,input{padding:5px;border-radius:4px;border:1px solid #ccc;}
</style>
</head>
<body>
<?php include 'sidebar.php'; ?>


<div class="main-content">
<h1>Миний Тайлан</h1>

<div class="filter-box">
    <form method="GET" style="display:flex;align-items:center;gap:10px;">
        <label>Он/сар:</label>
        <input type="month" name="month" value="<?=htmlspecialchars($filter_month)?>">
        <button type="submit">Шүүх</button>
        <a href="engineer_report.php"><button type="button">Арилгах</button></a>
    </form>
    <div style="margin-left:auto; display:flex; gap:8px;">
        <form method="GET">
            <input type="hidden" name="month" value="<?=htmlspecialchars($filter_month)?>">
            <input type="hidden" name="export" value="csv">
            <button type="submit">CSV татах</button>
        </form>
        <form method="GET">
            <input type="hidden" name="month" value="<?=htmlspecialchars($filter_month)?>">
            <input type="hidden" name="export" value="xls">
            <button type="submit">Excel татах</button>
        </form>
    </div>
</div>

<div class="card-summary">
    <h2>Нийт эд хөрөнгө: <?= $total_inventory ?></h2>
</div>

<h2>Ангилал бүрээр хуваарилалт</h2>
<canvas id="categoryChart" width="400" height="200"></canvas>

<h2>Сургуулиар хуваарилалт</h2>
<table>
<tr><th>Сургууль</th><th>Тоо ширхэг</th></tr>
<?php for($i=0;$i<count($schools);$i++): ?>
<tr>
    <td><?= htmlspecialchars($schools[$i]) ?></td>
    <td><?= (int)$school_counts[$i] ?></td>
</tr>
<?php endfor; ?>
</table>

<h2>Сүүлд нэмэгдсэн 10 эд хөрөнгө</h2>
<table>
<tr><th>Эд хөрөнгө</th><th>Ангилал</th><th>Сургууль</th><th>Нэмэгдсэн огноо</th></tr>
<?php while($item=$latest_items->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($item['name']) ?></td>
    <td><?= htmlspecialchars($item['category']) ?></td>
    <td><?= htmlspecialchars($item['school']) ?></td>
    <td><?= htmlspecialchars($item['created_at']) ?></td>
</tr>
<?php endwhile; ?>
</table>

<script>
const ctx = document.getElementById('categoryChart').getContext('2d');
new Chart(ctx,{
    type:'bar',
    data:{
        labels: <?= json_encode($categories) ?>,
        datasets:[{
            label:'Эд хөрөнгийн тоо',
            data: <?= json_encode($counts) ?>,
            backgroundColor:'rgba(0,64,128,0.7)',
            borderColor:'rgba(0,64,128,1)',
            borderWidth:1
        }]
    },
    options:{
        responsive:true,
        plugins:{legend:{display:false}, title:{display:true,text:'Ангилал бүрээр хуваарилалт'}},
        scales:{y:{beginAtZero:true}}
    }
});
</script>

</div>
</body>
</html>
