<?php
// ตัวอย่างการเชื่อมต่อกับฐานข้อมูลและการลงทะเบียนผู้ใช้
include('database2.php'); // เชื่อมต่อกับไฟล์ที่เก็บรายละเอียดการเชื่อมต่อฐานข้อมูล

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับค่าจากฟอร์ม
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // เข้ารหัสรหัสผ่าน

    // เตรียมคำสั่ง SQL สำหรับการแทรกข้อมูล
    $sql = "INSERT INTO okko (firstname, lastname, email, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $firstname, $lastname, $email, $password);

    if ($stmt->execute()) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
