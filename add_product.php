<?php
require 'security.php';
require_admin_post();
include 'db_supplements.php';

$name = trim($_POST['name'] ?? '');
$price = (float) ($_POST['price'] ?? 0);
$image = save_product_image($_FILES['image'] ?? []);

if ($name === '' || $price <= 0 || $image === null) {
    http_response_code(400);
    exit("Enter a name and price, and choose a JPG, PNG or WebP image under 2 MB.");
}

$stmt = $conn->prepare("INSERT INTO products (name, price, image) VALUES (?, ?, ?)");
$stmt->bind_param("sds", $name, $price, $image);
$stmt->execute();
echo "Product added successfully.";
