<?php
session_start();
include('connection.php');
if (!isset($_SESSION['id']) || !$_SESSION['admin']) { header('Location: login.php'); exit; }
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) { header('Location: driver_table.php'); exit; }
$id = (int)$_GET['id'];
$conn->prepare("UPDATE drivers SET is_active = 1 - is_active WHERE id = ?")->execute([$id]);
header('Location: driver_table.php');
