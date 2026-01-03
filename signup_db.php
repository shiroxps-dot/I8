<?php
session_start();
include('db_connect.php'); // เรียกใช้ไฟล์เชื่อมต่อที่เราสร้างไว้

if (isset($_POST['signup'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // ตรวจสอบอีเมลซ้ำ
    $check_email = "SELECT email FROM users WHERE email = '$email'";
    $query = mysqli_query($conn, $check_email);

    if (mysqli_num_rows($query) > 0) {
        $_SESSION['error'] = "อีเมลนี้มีผู้ใช้งานแล้ว";
        header("location: signup.php");
    } else {
        // บันทึกลงตาราง users
        $sql = "INSERT INTO users (fullname, email, password) VALUES ('$fullname', '$email', '$passwordHash')";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ";
            header("location: login.php");
        } else {
            $_SESSION['error'] = "เกิดข้อผิดพลาด: " . mysqli_error($conn);
            header("location: signup.php");
        }
    }
}

// เพิ่มส่วนนี้ในไฟล์ signup_db.php ก่อนสั่ง INSERT
$confirm_password = $_POST['confirm_password'];

if ($password !== $confirm_password) {
    $_SESSION['error'] = "รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน";
    header("location: register.php");
    exit();
}

if (mysqli_query($conn, $sql)) {
    echo "บันทึกสำเร็จ";
} else {
    echo "Error: " . mysqli_error($conn); // บรรทัดนี้จะบอกว่าทำไมข้อมูลไม่เข้า
}
?>

