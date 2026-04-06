<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'engineer'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

$user_id = $_SESSION['user_id'];

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $category = $_POST['category'];
    $location = $_POST['location'];
    $status = $_POST['status'];

    // Эд хөрөнгөг өөртөө хариуцсан байдлаар нэмэх
    $conn->query("INSERT INTO inventory (name, category, location, engineer_id, status) 
                  VALUES ('$name','$category','$location','$user_id','$status')");
    header("Location: engineer_inventory.php");
}
?>

<h2>Шинээр авсан эд хөрөнгө бүртгэх</h2>
<form method="post">
    <input type="text" name="name" placeholder="Эд хөрөнгийн нэр" required><br>
    <input type="text" name="category" placeholder="Ангилал"><br>
    <input type="text" name="location" placeholder="Байршил"><br>
    <select name="status">
        <option value="Идэвхтэй">Идэвхтэй</option>
        <option value="Эвдэрсэн">Эвдэрсэн</option>
        <option value="Засвард орсон">Засвард орсон</option>
    </select><br>
    <button type="submit" name="add">Нэмэх</button>
</form>
