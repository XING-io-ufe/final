<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'engineer'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

// Статус шинэчлэх
if(isset($_POST['update_status'])){
    $request_id = $_POST['request_id'];
    $status = $_POST['status'];
    $comment = $_POST['comment'];

    $stmt = $conn->prepare("UPDATE repair_requests SET status=?, comment=? WHERE id=?");
    $stmt->bind_param("ssi", $status, $comment, $request_id);
    $stmt->execute();
    $stmt->close();
}

// Ирсэн хүсэлтүүд
$requests = $conn->query("
    SELECT r.id, u.email, d.name as department_name, r.room_no, r.requester_name, r.phone, r.issue, r.status, r.comment, r.created_at 
    FROM repair_requests r
    JOIN users u ON r.user_id=u.id
    JOIN departments d ON r.department_id=d.id
    ORDER BY r.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Засварын хүсэлтүүд</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; display: flex; background: #f0f2f5; }
        /* Sidebar */
        .sidebar { width: 220px; background: #004080; color: white; display: flex; flex-direction: column; padding-top: 20px; min-height: 100vh; }
        .sidebar-header { text-align: center; margin-bottom: 20px; }
        .sidebar-logo { width: 100px; height: auto; margin-bottom: 10px; border-radius: 8px; border: 2px solid #fff; }
        .sidebar h2 { font-size: 20px; margin-bottom: 15px; }
        .sidebar a { text-decoration: none; color: white; padding: 12px 20px; margin: 5px 10px; border-radius: 5px; transition: background 0.3s; }
        .sidebar a:hover { background: #0066cc; }

        /* Main Content */
        .main-content { flex: 1; padding: 30px; overflow-x: auto; }
        h2 { color: #004080; margin-bottom: 20px; }

        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; font-size: 14px; }
        th { background: #004080; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        tr:hover { background: #e0f0ff; }

        select, textarea, button { width: 100%; padding: 6px; margin-top: 3px; margin-bottom: 5px; border-radius: 5px; border: 1px solid #ccc; font-size: 14px; }
        button { background: #004080; color: white; border: none; font-weight: bold; cursor: pointer; transition: 0.3s; }
        button:hover { background: #0066cc; }

        @media(max-width: 768px){
            body { flex-direction: column; }
            .sidebar { width: 100%; min-height: auto; }
            .main-content { margin-left: 0; padding: 15px; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    
<?php include 'sidebar.php'; ?>
    <!-- Main Content -->
    <div class="main-content">
        <h2>Ирсэн засварын дуудлагууд</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Хэрэглэгч</th>
                <th>Сургууль</th>
                <th>Өрөө</th>
                <th>Хүсэлт гаргагч</th>
                <th>Утас</th>
                <th>Асуудал</th>
                <th>Статус</th>
                <th>Тайлбар</th>
                <th>Огноо</th>
                <th>Үйлдэл</th>
            </tr>
            <?php while($row = $requests->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['department_name']) ?></td>
                <td><?= htmlspecialchars($row['room_no']) ?></td>
                <td><?= htmlspecialchars($row['requester_name']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['issue']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= htmlspecialchars($row['comment']) ?></td>
                <td><?= $row['created_at'] ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
                        <select name="status" required>
                            <option value="ШИНЭ" <?= $row['status']=="ШИНЭ"?"selected":"" ?>>ШИНЭ</option>
                            <option value="ХҮЛЭЭН АВСАН" <?= $row['status']=="ХҮЛЭЭН АВСАН"?"selected":"" ?>>ХҮЛЭЭН АВСАН</option>
                            <option value="ДУУССАН" <?= $row['status']=="ДУУССАН"?"selected":"" ?>>ДУУССАН</option>
                        </select>
                        <textarea name="comment" placeholder="Тайлбар..."><?= htmlspecialchars($row['comment']) ?></textarea>
                        <button type="submit" name="update_status">Шинэчлэх</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
