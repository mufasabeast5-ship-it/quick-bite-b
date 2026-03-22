<?php
require_once 'db.php';

verifyAdmin($pdo);

$data = $_POST;
$imagePath = '';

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
        // Fix: Use a relative URL for the frontend
        $imagePath = 'http://localhost:8000/uploads/' . $newFileName;
    }
} else {
    // If user provided a URL string instead (e.g. from existing data or external URL)
    $imagePath = isset($data['image']) ? $data['image'] : '';
}

if (!isset($data['name']) || !isset($data['price'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Name and price required']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO foods (name, description, price, image, category, rating, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([
    $data['name'],
    $data['description'] ?? '',
    $data['price'],
    $imagePath,
    $data['category'] ?? '',
    $data['rating'] ?? 0,
    isset($data['is_featured']) ? (int) $data['is_featured'] : 0
]);

$foodId = $pdo->lastInsertId();
$stmt = $pdo->prepare("SELECT * FROM foods WHERE id = ?");
$stmt->execute([$foodId]);
$food = $stmt->fetch();

$food['id'] = (int) $food['id'];
$food['price'] = (float) $food['price'];
$food['rating'] = (float) $food['rating'];

echo json_encode($food);
?>