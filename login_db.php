<?php
session_start();
include('db_connect.php'); 

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $query = mysqli_query($conn, $sql);

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        
        if (password_verify($password, $row['password'])) {
            // เก็บข้อมูลลง Session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['fullname'];
            $_SESSION['user_role'] = $row['role'];

            header("location: index.php"); 
        } else {
            $_SESSION['error'] = "รหัสผ่านไม่ถูกต้อง";
            header("location: login.php");
        }
    } else {
        $_SESSION['error'] = "ไม่พบอีเมลนี้ในระบบ";
        header("location: login.php");
    }
}
?>