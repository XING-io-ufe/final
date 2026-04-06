<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}
require '../db.php';

$id = $_GET['id'];
$conn->query("DELETE FROM inventory WHERE id=$id");
header("Location: inventory.php");
