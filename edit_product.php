<?php
require 'security.php';
require_admin_post();
include 'db_supplements.php';

$id = (int) ($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$price = (float) ($_POST['price'] ?? 0);
$hasImage = !empty($_FILES['image']['name']);
$image = $hasImage ? save_product_image($_FILES['image']) : null;

if ($name === '' || $price <= 0 || ($hasImage && $image === null)) {
    http_response_code(400);
    exit("Enter a name and price. Images must be JPG, PNG or WebP under 2 MB.");
}

if ($hasImage) {
    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, image = ? WHERE id = ?");
    $stmt->bind_param("sdsi", $name, $price, $image, $id);
} else {
    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ? WHERE id = ?");
    $stmt->bind_param("sdi", $name, $price, $id);
}
$stmt->execute();
echo "Product updated successfully.";
