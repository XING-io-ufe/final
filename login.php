<?php
session_start();
require 'db.php'; // MySQL холболт

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role']; // сонгосон хэрэглэгчийн төрөл

    // Хэрэглэгч хайх
    $sql = "SELECT * FROM users WHERE email='$email' AND role='$role'";
    $result = $conn->query($sql);

    if($result && $result->num_rows == 1){
        $row = $result->fetch_assoc();

        // Password шалгах
        if(password_verify($password, $row['password']) || $password == $row['password']){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];

            // Role-д тохирсон dashboard руу чиглүүлэх
            if($row['role'] == 'admin'){
                header("Location: admin/dashboard.php");
            } elseif($row['role'] == 'engineer'){
                header("Location: engineer/dashboard.php");
            } else {
                header("Location: user/dashboard.php");
            }
            exit;
        } else {
            $error = "Нууц үг буруу!";
        }
    } else {
        $error = "И-мэйл эсвэл хэрэглэгчийн төрөл буруу!";
    }
}
?>

<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <title>Нэвтрэх</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            /* Арын зураг */
            background: url('IT.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background: rgba(0, 0, 0, 0.7); /* тунгалаг хар */
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.5);
            width: 350px;
            color: #fff;
        }
        h2 {
            text-align: center;
            color: #ffdd00;
            margin-bottom: 20px;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: none;
            font-size: 14px;
        }
        input, select {
            background: #fff;
            color: #000;
        }
        button {
            background-color: #004080;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background-color: #0066cc;
        }
        .error {
            color: #ff4444;
            text-align: center;
            margin-bottom: 10px;
        }
        .back-link {
            display: inline-block;
            padding: 10px;
            background: #ffdd00;
            color: #000;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            text-align: center;
            width: 100%;
            margin-top: 10px;
            transition: 0.3s;
        }
        .back-link:hover {
            background: #e6c200;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Нэвтрэх</h2>
        <form method="post">
            <input type="email" name="email" placeholder="И-мэйл" required>
            <input type="password" name="password" placeholder="Нууц үг" required>
            <select name="role" required>
                <option value="">Хэрэглэгчийн төрөл сонгоно уу</option>
                <option value="admin">Админ</option>
                <option value="engineer">Инженер</option>
                <option value="user">Энгийн хэрэглэгч</option>
            </select>
            <button type="submit" name="login">Нэвтрэх</button>
        </form>

        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

        <!-- Буцах товч -->
        <a href="index.php" class="back-link">← Буцах</a>
    </div>
</body>
</html>
