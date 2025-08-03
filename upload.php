<?php
session_start();

// เช็คว่าผู้ใช้ล็อกอินแล้วหรือยัง

$uploadSuccess = false;
$uploadDir = 'uploads/';
$uploadedFilePath = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_image'])) {
    $fileName = basename($_FILES['profile_image']['name']);
    $targetFilePath = $uploadDir . $fileName;

    // ตรวจสอบว่าอัปโหลดสำเร็จหรือไม่
    if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetFilePath)) {
        $uploadSuccess = true;
        $uploadedFilePath = $targetFilePath;

        // บันทึกเส้นทางไฟล์ใน session หรือฐานข้อมูล
        $_SESSION['profile_image'] = $targetFilePath;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload and Display Profile Image</title>
</head>
<body>
    <h1>Upload and Display Profile Image</h1>

    <?php if ($uploadSuccess): ?>
        <p>Image uploaded successfully!</p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label for="profile_image">Choose profile image:</label>
        <input type="file" name="profile_image" id="profile_image" required>
        <button type="submit">Upload</button>
    </form>

    <?php
    // แสดงภาพถ้ามีการอัปโหลด
    if (isset($_SESSION['profile_image'])) {
        echo '<h2>Your Profile Image:</h2>';
        echo '<img src="' . $_SESSION['profile_image'] . '" alt="Profile Image" style="max-width: 200px;">';
    }
    ?>
</body>
</html>
