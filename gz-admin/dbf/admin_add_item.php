<?php
require_once '../admin-contrl/db.php';
header('Content-Type: application/json');

try {
    // Required fields
    $required = ['name', 'price', 'place_name', 'location', 'category'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            echo json_encode(['status' => 'error', 'message' => "Missing field: $field"]);
            exit;
        }
    }

    $name = trim($_POST['name']);
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price']);
    $place_name = trim($_POST['place_name']);
    $location = trim($_POST['location']);
    $category = trim($_POST['category']);

    // --- IMAGE UPLOAD ---
    if (!isset($_FILES['image'])) {
        echo json_encode(['status' => 'error', 'message' => 'Image file missing']);
        exit;
    }

    $img = $_FILES['image'];

    if ($img['error'] !== 0) {
        echo json_encode(['status' => 'error', 'message' => 'Image upload error']);
        exit;
    }

    // Validate type
    $allowed = ['image/jpeg', 'image/png'];
    if (!in_array($img['type'], $allowed)) {
        echo json_encode(['status' => 'error', 'message' => 'Only JPG and PNG allowed']);
        exit;
    }

    // Create folder if not exists
    $uploadDir = '../../assets/images/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Save image
    $ext = pathinfo($img['name'], PATHINFO_EXTENSION);
    $newName = 'item_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
    $targetPath = $uploadDir . $newName;

    if (!move_uploaded_file($img['tmp_name'], $targetPath)) {
        echo json_encode(['status' => 'error', 'message' => 'Could not save file']);
        exit;
    }

    // Convert file path for display
    $image_url = 'assets/images/' . $newName;

    // Insert item
    $sql = "INSERT INTO items (name, description, price, image_url, place_name, location, category)
            VALUES (:name, :description, :price, :image_url, :place_name, :location, :category)";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':name' => $name,
        ':description' => $description,
        ':price' => $price,
        ':image_url' => $image_url,
        ':place_name' => $place_name,
        ':location' => $location,
        ':category' => $category
    ]);

    echo json_encode(['status' => 'success', 'message' => 'Item added successfully']);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
