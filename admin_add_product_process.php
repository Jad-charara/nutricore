<?php
session_start();

if (!isset($_SESSION['is_admin'])) {
    die("Access denied");
}

require "db.php";

// Get form data
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = $_POST['price'] ?? '';
$category_id = $_POST['category_id'] ?? '';

// Validate text fields
if (
    $name === '' ||
    $description === '' ||
    $price === '' ||
    $category_id === ''
) {
    die("Please fill all fields");
}

// Validate image upload
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== 0) {
    die("No image uploaded");
}

// Uploaded image information
$imageName = $_FILES['image']['name'];
$tmpName = $_FILES['image']['tmp_name'];

// Upload folder
$uploadFolder = "uploads/";

// Create uploads folder if missing
if (!is_dir($uploadFolder)) {
    mkdir($uploadFolder);
}

// Create unique image name
$extension = pathinfo($imageName, PATHINFO_EXTENSION);
$newImageName = time() . "_" . uniqid() . "." . $extension;

// Final image path saved in database
$imagePath = $uploadFolder . $newImageName;

// Move uploaded file from temporary folder to uploads folder
if (!move_uploaded_file($tmpName, $imagePath)) {
    die("Image upload failed");
}

// Insert product into database
$sql = "INSERT INTO products
(category_id, name, description, price, image)

VALUES

('$category_id', '$name', '$description', '$price', '$imagePath')";

if (mysqli_query($conn, $sql)) {
    header("Location: admin_orders.php?product=added");
    exit;
} else {
    die("Insert failed: " . mysqli_error($conn));
}
?>