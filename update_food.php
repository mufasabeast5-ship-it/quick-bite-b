<?php
require_once 'db.php';

verifyAdmin($pdo);

// Handle update with potential file upload
// If FormData is used, we need to access via $_POST
$data = $_POST;
$hasImage = false;
$imagePath = '';

// Check if a new file is uploaded
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    $fileTmpPath = $_FILES['image']['tmp_name'];
    $fileName = $_FILES['image']['name'];
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));

    $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
    $uploadFileDir = './uploads/';
    $dest_path = $uploadFileDir . $newFileName;

    if (move_uploaded_file($fileTmpPath, $dest_path)) {
        $imagePath = 'http://localhost:8000/uploads/' . $newFileName;
        $hasImage = true;
    }
} elseif (isset($data['image']) && !empty($data['image'])) {
    // If user provided a URL string (or kept old one)
    $imagePath = $data['image'];
    $hasImage = true;
}

if (!isset($data['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Food ID required']);
    exit;
}

if ($hasImage) {
    $stmt = $pdo->prepare("UPDATE foods SET name = ?, description = ?, price = ?, image = ?, category = ?, rating = ?, is_featured = ? WHERE id = ?");
    $stmt->execute([
        $data['name'],
        $data['description'],
        $data['price'],
        $imagePath,
        $data['category'],
        $data['rating'],
        isset($data['is_featured']) ? (int) $data['is_featured'] : 0,
        $data['id']
    ]);
} else {
    // Keep existing image
    $stmt = $pdo->prepare("UPDATE foods SET name = ?, description = ?, price = ?, category = ?, rating = ?, is_featured = ? WHERE id = ?");
    $stmt->execute([
        $data['name'],
        $data['description'],
        $data['price'],
        $data['category'],
        $data['rating'],
        isset($data['is_featured']) ? (int) $data['is_featured'] : 0,
        $data['id']
    ]);
}

$stmt = $pdo->prepare("SELECT * FROM foods WHERE id = ?");
$stmt->execute([$data['id']]);
$food = $stmt->fetch();

$food['id'] = (int) $food['id'];
$food['price'] = (float) $food['price'];
$food['rating'] = (float) $food['rating'];

echo json_encode($food);
?>