<?php
require_once '../incl/contrl/conn.php';

// Handle CREATE
if (isset($_POST['add_item'])) {
    $name = $_POST['title'];
    $desc = $_POST['description'];
    $price = $_POST['price'];

    // Handle image upload
    $image = null;
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../assets/images/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $image = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $image);
    }

    $stmt = $pdo->prepare("INSERT INTO items (title, description, price, image) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $desc, $price, $image]);
    header("Location: admin_items.php");
    exit;
}

// Handle DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM items WHERE id=?");
    $stmt->execute([$id]);
    header("Location: admin_items.php");
    exit;
}

// Handle UPDATE
if (isset($_POST['update_item'])) {
    $id = $_POST['id'];
    $name = $_POST['title'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $image = $_POST['existing_image'];

    // If new image is uploaded
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../assets/images/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $image = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $image);
    }

    $stmt = $pdo->prepare("UPDATE items SET name=?, description=?, price=?, image=? WHERE id=?");
    $stmt->execute([$name, $desc, $price, $image, $id]);
    header("Location: admin_items.php");
    exit;
}

// Fetch all items
$items = $pdo->query("SELECT * FROM items ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Manage Items</title>
</head>
<style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f8;
      padding: 20px;
    }
    h1 {
      text-align: center;
    }
    form {
      display: inline-block;
      background: #fff;
      padding: 20px;
      margin: 20px auto;
      width: 400px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    #editModal{
        float: right;
        background-color: tan;
    }
    input, textarea {
      width: 100%;
      padding: 8px;
      margin: 6px 0;
      border-radius: 4px;
      border: 1px solid #ccc;
    }
    button {
      background: #28a745;
      color: #fff;
      border: none;
      padding: 10px 15px;
      cursor: pointer;
      border-radius: 4px;
    }
    button:hover {
      background: #218838;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      margin-top: 30px;
    }
    th, td {
      padding: 10px;
      border: 1px solid #ddd;
      text-align: center;
    }
    img {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 6px;
    }
    .delete-btn {
      background: #dc3545;
    }
    .edit-btn {
      background: #007bff;
    }
</style>
<body>

<h1>Admin - Manage Items</h1>

<!-- ADD ITEM FORM -->
<form method="POST" enctype="multipart/form-data">
  <h3>Add New Item</h3>
  <input type="text" name="title" placeholder="Item Title" required>
  <textarea name="description" placeholder="Description"></textarea>
  <input type="number" step="0.01" name="price" placeholder="Price" required>
  <input type="file" name="image" accept="image/*">
  <button type="submit" name="add_item">Add Item</button>
</form>

<!-- UPDATE MODAL FORM -->
<div id="editModal" style="display:none;">
  <form method="POST" enctype="multipart/form-data" id="editForm">
    <h3>Edit Item</h3>
    <input type="hidden" name="id" id="edit_id">
    <input type="hidden" name="existing_image_url" id="existing_imageurl">
    <input type="text" name="title" id="edit_title" required>
    <textarea name="description" id="edit_description"></textarea>
    <input type="number" step="0.01" name="price" id="edit_price" required>
    <input type="file" name="image" accept="image/*">
    <button type="submit" name="update_item">Update Item</button>
    <button type="button" onclick="closeEditForm()">Cancel</button>
  </form>
</div>

<!-- ITEMS TABLE -->
<table>
  <tr>
    <th>ID</th>
    <th>Image</th>
    <th>Name</th>
    <th>Description</th>
    <th>Price (₦)</th>
    <th>Actions</th>
  </tr>

  <?php foreach ($items as $item): ?>
  <tr>
    <td><?= $item['id'] ?></td>
    <td>
      <?php if ($item['image_url']): ?>
        <img src="<?= $item['image_url'] ?>" alt="item">
      <?php endif; ?>
    </td>
    <td><?= htmlspecialchars($item['title']) ?></td>
    <td><?= htmlspecialchars($item['description']) ?></td>
    <td><?= number_format($item['price'], 2) ?></td>
    <td>
      <button class="edit-btn" onclick="openEditForm(<?= htmlspecialchars(json_encode($item)) ?>)">Edit</button>
      <a href="?delete=<?= $item['id'] ?>" onclick="return confirm('Delete this item?')">
        <button class="delete-btn">Delete</button>
      </a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>



<script>
function openEditForm(item) {
  document.getElementById('editModal').style.display = 'block';
  document.getElementById('edit_id').value = item.id;
  document.getElementById('edit_title').value = item.title;
  document.getElementById('edit_description').value = item.description;
  document.getElementById('edit_price').value = item.price;
  document.getElementById('existing_image').value = item.image;
}

function closeEditForm() {
  document.getElementById('editModal').style.display = 'none';
}
</script>

</body>
</html>
