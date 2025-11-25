<?php

include 'config.php';

if (!isset($_GET['id'])) {
    die("No product ID provided!");
}
$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->execute([$id]);

header("Location: products.php");
exit();
