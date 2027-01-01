<?php
require 'security.php';
require_admin_post();
include 'db_supplements.php';

$id = (int) ($_POST['id'] ?? 0);
$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
echo "Product deleted successfully.";
