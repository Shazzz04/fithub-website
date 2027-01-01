<?php
require 'security.php';
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM classes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$class = $stmt->get_result()->fetch_assoc();
if (!$class) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Class</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Edit Class</h2>

    <form action="process.php" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo e($class['id']); ?>">
        <input type="text" name="category" placeholder="Category" value="<?php echo e($class['category']); ?>" required>
        <input type="text" name="plan_name" placeholder="Plan Name" value="<?php echo e($class['plan_name']); ?>" required>
        <input type="text" name="price" placeholder="Price" value="<?php echo e($class['price']); ?>" required>
        <input type="text" name="feature1" placeholder="Feature 1" value="<?php echo e($class['feature1']); ?>" required>
        <input type="text" name="feature2" placeholder="Feature 2" value="<?php echo e($class['feature2']); ?>" required>
        <button type="submit" name="edit">Update Class</button>
    </form>

    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>