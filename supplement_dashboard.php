<?php
require 'security.php';
if (!isset($_SESSION['admin'])) {
  header('Location: admin.php');
  exit();
}
include 'db_supplements.php';

// Every change is a POST with our own form token
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_admin_post();
  $id = (int) ($_POST['id'] ?? 0);

  if (isset($_POST['delete'])) {
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
  } else {
    $name = trim($_POST['name'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $image = trim($_POST['image'] ?? '');
    if ($id) {
      $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, image = ? WHERE id = ?");
      $stmt->bind_param("sdsi", $name, $price, $image, $id);
    } else {
      $stmt = $conn->prepare("INSERT INTO products (name, price, image) VALUES (?, ?, ?)");
      $stmt->bind_param("sds", $name, $price, $image);
    }
  }
  $stmt->execute();
  header('Location: supplement_dashboard.php');
  exit();
}

// Fetch all supplements
$supplements = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Supplement Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <style>

    .container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
    }
    table, th, td {
      border: 1px solid #ddd;
    }
    th, td {
      padding: 10px;
      text-align: center;
    }
    th {
      background:rgb(203, 122, 16);
    }
    .btn {
      background:rgb(174, 154, 39);
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      transition: background 0.3s;
      margin: 10px;
      text-decoration: none;
      font-size: 16px;
    }
    .btn:hover {
      background:rgba(145, 128, 33, 0.61);
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Manage Supplements</h2>
    <form method="POST" action="supplement_dashboard.php">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="id" id="supplementId">
      <input type="text" name="name" id="supplementName" placeholder="Supplement Name" required>
      <input type="number" step="0.01" min="0" name="price" id="supplementPrice" placeholder="Price" required>
      <input type="text" name="image" id="supplementImage" placeholder="Image URL" required>
      <button type="submit" class="btn">Save</button>
    </form>
    <h3>Existing Supplements</h3>
    <table>
      <tr>
        <th>Name</th>
        <th>Price</th>
        <th>Image</th>
        <th>Actions</th>
      </tr>
      <?php while ($supplement = $supplements->fetch_assoc()) { ?>
      <tr>
        <td><?php echo e($supplement['name']); ?></td>
        <td><?php echo e($supplement['price']); ?></td>
        <td><img src="<?php echo e($supplement['image']); ?>" alt="<?php echo e($supplement['name']); ?>" width="50"></td>
        <td>
          <button type="button" class="btn" data-item="<?php echo e(json_encode($supplement)); ?>" onclick="editSupplement(JSON.parse(this.dataset.item))">Edit</button>
          <form method="POST" action="supplement_dashboard.php" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this supplement?')">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo (int) $supplement['id']; ?>">
            <button type="submit" name="delete" class="btn">Delete</button>
          </form>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>

  <script>
    function editSupplement({ id, name, price, image }) {
      document.getElementById('supplementId').value = id;
      document.getElementById('supplementName').value = name;
      document.getElementById('supplementPrice').value = price;
      document.getElementById('supplementImage').value = image;
    }
  </script>
</body>
</html>

<?php
$conn->close();
?>